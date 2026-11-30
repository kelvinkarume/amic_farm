<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class MpesaCallbackController extends Controller
{
    public function handleCallback(Request $request, MpesaService $mpesaService)
    {
        $callbackData = $request->json()->all();

        $callback = $callbackData['Body']['stkCallback'] ?? null;
        $resultCode = $callback['ResultCode'] ?? null;
        $checkoutRequestID = $callback['CheckoutRequestID'] ?? null;

        if (!$callback || !$checkoutRequestID || !is_numeric($resultCode)) {
            Log::warning('M-Pesa callback received an invalid payload.');
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Invalid callback'], 400);
        }

        $order = Order::where('checkout_request_id', $checkoutRequestID)->first();

        if (!$order) {
            Log::warning('M-Pesa callback did not match an order.');
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Order not found'], 404);
        }

        // The callback endpoint is public by design. Confirm its result against
        // Daraja so a forged HTTP request cannot mark an unpaid order as paid.
        $verified = $mpesaService->queryStkPush($checkoutRequestID);
        if (!$verified || (string) ($verified['CheckoutRequestID'] ?? '') !== $checkoutRequestID
            || !is_numeric($verified['ResultCode'] ?? null)
            || (int) $verified['ResultCode'] !== (int) $resultCode) {
            Log::warning('M-Pesa callback could not be verified with Daraja.');
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Verification temporarily unavailable'], 503);
        }

        if ((int) $resultCode === 0) {
            $items = $callback['CallbackMetadata']['Item'] ?? [];
            $metadata = collect($items)->keyBy('Name');
            $receipt = $metadata->get('MpesaReceiptNumber')['Value'] ?? null;
            $paidAmount = $metadata->get('Amount')['Value'] ?? null;

            if (!$receipt || !is_numeric($paidAmount) || (int) round($order->total_amount) !== (int) $paidAmount) {
                Log::warning('M-Pesa success callback did not match the order amount or receipt.');
                return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Payment details mismatch'], 400);
            }

            DB::transaction(function () use ($order, $receipt) {
                $order = Order::whereKey($order->id)->lockForUpdate()->with('items')->first();
                if ($order->status !== 'pending') return;

                if (Order::where('mpesa_receipt_number', $receipt)->where('id', '!=', $order->id)->exists()) {
                    Log::warning('M-Pesa receipt number is already linked to another order.');
                    return;
                }

                $order->update(['status' => 'completed', 'mpesa_receipt_number' => $receipt, 'stock_reserved' => false, 'paid_at' => now()]);
            });

            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
        }

        if ($order->status === 'pending') {
            DB::transaction(function () use ($order) {
                $locked = Order::whereKey($order->id)->lockForUpdate()->with('items')->first();
                if ($locked->status !== 'pending') return;
                if ($locked->stock_reserved) {
                    foreach ($locked->items as $item) {
                        if ($item->product_id) \App\Models\Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                    $locked->update(['stock_reserved' => false]);
                }
                $locked->update(['status' => 'failed']);
            });
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Failure recorded']);
    }
}
