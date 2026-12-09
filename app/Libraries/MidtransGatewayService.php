<?php

namespace App\Libraries;

use Config\Midtrans as MidtransConfig;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransGatewayService
{
    public function __construct()
    {
        $config = new MidtransConfig();

        if (empty($config->serverKey)) {
            throw new \RuntimeException(
                'Midtrans Server Key belum dikonfigurasi.'
            );
        }

        Config::$serverKey = $config->serverKey;
        Config::$clientKey = $config->clientKey;
        Config::$isProduction = $config->isProduction;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Membuat transaksi Snap
     */
    public function createTransaction(array $params): array
    {
        $response = Snap::createTransaction($params);

        return [
            'token' => $response->token,
            'redirect_url' => $response->redirect_url,
        ];
    }

    /**
     * Mengambil status transaksi dari Midtrans
     */
    public function getTransactionStatus(string $orderId): object
    {
        return Transaction::status($orderId);
    }
}
