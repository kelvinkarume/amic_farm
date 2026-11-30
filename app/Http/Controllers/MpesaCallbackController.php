<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MpesaCallbackController extends Controller
{
    public function handleCallback(Request $request)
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

        // Ignore duplicate callbacks or callbacks arriving after an admin action.
        if ($order->status !== 'pending') {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Already processed']);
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

            $order->update([
                'status' => 'completed',
                'mpesa_receipt_number' => $receipt,
            ]);

            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
        }

        $order->update(['status' => 'failed']);

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Failure recorded']);
    }
}
