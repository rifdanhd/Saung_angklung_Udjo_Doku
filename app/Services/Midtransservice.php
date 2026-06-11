<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function createSnapToken($order)
    {
        $items = is_string($order->items)
            ? json_decode($order->items, true)
            : $order->items;

      $params = [
    'transaction_details' => [
        'order_id'     => $order->order_code,
        'gross_amount' => $order->total_bayar,
    ],
    'customer_details' => [
        'first_name' => $order->nama_pemesan,
        'email'      => $order->email,
        'phone'      => $order->no_telepon ?? '',
    ],
    'item_details' => array_map(fn($item) => [
        'id'       => $item['id'],
        'name'     => $item['name'],
        'price'    => $item['price'],
        'quantity' => $item['quantity'],
    ], $items),

    // Tambahkan ini! 👇
    'callbacks' => [
        'notification' => 'https://nonencyclopedical-huong-nonstylized.ngrok-free.dev/payment/notification',
    ],
];


        return Snap::getSnapToken($params);
    }
}