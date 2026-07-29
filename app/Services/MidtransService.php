<?php

namespace App\Services;

require_once base_path('vendor/midtrans/midtrans-php/Midtrans.php');

class MidtransService
{
    public function __construct()
    {
        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$clientKey = config('services.midtrans.client_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('services.midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = config('services.midtrans.is_3ds');
    }

    public function createSnapToken(array $params): string
    {
        return \Midtrans\Snap::createTransaction($params)->token;
    }

    public function getClientKey(): string
    {
        return config('services.midtrans.client_key');
    }
}