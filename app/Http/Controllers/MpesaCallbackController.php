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
        Log::info('Mpesa Callback Received:', $callbackData);

        $resultCode = $callbackData['Body']['stkCallback']['ResultCode'] ?? null;
        $checkoutRequestID = $callbackData['Body']['stkCallback']['CheckoutRequestID'] ?? null;

        if ($checkoutRequestID) {
            $order = Order::where('checkout_request_id', $checkoutRequestID)->first();

            if ($order) {
                if ($resultCode == 0) {
                    // Success! Extract MpesaReceiptNumber
                    $items = $callbackData['Body']['stkCallback']['CallbackMetadata']['Item'] ?? [];
                    $receipt = null;

                    foreach ($items as $item) {
                        if ($item['Name'] === 'MpesaReceiptNumber') {
                            $receipt = $item['Value'];
                            break;
                        }
                    }

                    $order->update([
                        'status' => 'completed', // or 'paid' depending on your schema enum
                        'mpesa_receipt_number' => $receipt
                    ]);
                    
                    return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
                } else {
                    // Payment cancelled or failed
                    $order->update(['status' => 'failed']);
                    return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Transaction Failed']);
                }
            }
        }

        return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Order Not Found']);
    }
}