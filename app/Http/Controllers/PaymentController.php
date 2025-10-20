<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function checkout(Product $product)
    {
        return view('payment.checkout', compact('product'));
    }

    public function getSnapToken(Request $request, Product $product)
    {
        // Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        // Mendapatkan data order dari database
        $orderId = 'ORDER-' . time();

        // Parameter ke Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $product->price,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ],
            'item_details' => [
                [
                    'id' => $product->id,
                    'price' => $product->price,
                    'quantity' => 1,
                    'name' => $product->name,
                ],
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return response()->json(['token' => $snapToken]);
    }

    public function handleNotification(Request $request)
    {
        $notification = $request->all();

        // Logika untuk memperbarui status pesanan berdasarkan notifikasi
        $order = Order::find($notification['order_id']);
        if ($notification['transaction_status'] == 'settlement') {
            $order->status = 'paid';
        } elseif ($notification['transaction_status'] == 'cancel' || $notification['transaction_status'] == 'deny' || $notification['transaction_status'] == 'expire') {
            $order->status = 'failed';
        }
        $order->save();

        return response()->json(['status' => 'success']);
    }
}
