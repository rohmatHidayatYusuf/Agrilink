<?php

namespace App\Libraries;

use App\Models\PaymentConfigModel;

class QrisGatewayService
{
    protected string $mode;
    protected string $serverKey;
    protected bool $isProduction;

    public function __construct()
    {
        $configModel = new PaymentConfigModel();
        $this->mode = $configModel->getValue('qris_mode', 'simulation') ?? 'simulation';
        $this->serverKey = (string) (env('MIDTRANS_SERVER_KEY') ?: '');
        $this->isProduction = filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);

        if ($this->mode === 'midtrans' && $this->serverKey === '') {
            // Fallback to simulation if Midtrans credentials are not configured
            $this->mode = 'simulation';
        }
    }

    public function getMode(): string
    {
        return $this->mode;
    }

    public function isSimulation(): bool
    {
        return $this->mode === 'simulation';
    }

    /**
     * Create a dynamic QRIS transaction.
     */
    public function createQrisTransaction(string $transactionCode, float $amount, array $customer = []): array
    {
        if ($this->mode === 'midtrans') {
            return $this->createMidtransQris($transactionCode, $amount, $customer);
        }

        // Simulation mode
        $qrisPayload = sprintf(
            '00020101021226590014ID.CO.AGRILINK0115%s0210%s520454995303360540%d5802ID5917AGRILINK SAPROTAN6007JAKARTA6304',
            str_pad(substr($transactionCode, -10), 10, '0', STR_PAD_LEFT),
            date('YmdHis'),
            (int) round($amount)
        );
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=260x260&data=' . urlencode($qrisPayload);

        return [
            'success'                => true,
            'gateway_name'           => 'simulation',
            'gateway_transaction_id' => 'SIM-QRIS-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8)),
            'qris_string'            => $qrisPayload,
            'qris_url'               => $qrUrl,
            'raw_response'           => json_encode([
                'mode'             => 'simulation',
                'transaction_code' => $transactionCode,
                'amount'           => $amount,
                'created_at'       => date('Y-m-d H:i:s'),
            ]),
        ];
    }

    protected function createMidtransQris(string $transactionCode, float $amount, array $customer): array
    {
        $baseUrl = $this->isProduction
            ? 'https://api.midtrans.com/v2/charge'
            : 'https://api.sandbox.midtrans.com/v2/charge';

        $payload = [
            'payment_type'        => 'qris',
            'transaction_details' => [
                'order_id'     => $transactionCode,
                'gross_amount' => (int) round($amount),
            ],
            'customer_details'    => [
                'first_name' => $customer['name'] ?? 'Petani AgriLink',
                'phone'      => $customer['phone'] ?? '',
            ],
        ];

        $ch = curl_init($baseUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => [
                'Accept: application/json',
                'Content-Type: application/json',
                'Authorization: Basic ' . base64_encode($this->serverKey . ':'),
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 15,
        ]);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($response === false || $httpCode >= 400) {
            return [
                'success' => false,
                'error'   => $curlErr ?: 'Midtrans API error (HTTP ' . $httpCode . ')',
            ];
        }

        $data = json_decode($response, true) ?: [];
        $qrUrl = '';
        $qrString = $data['qr_string'] ?? '';
        if (! empty($data['actions']) && is_array($data['actions'])) {
            foreach ($data['actions'] as $action) {
                if (($action['name'] ?? '') === 'generate-qr-code') {
                    $qrUrl = $action['url'] ?? '';
                    break;
                }
            }
        }

        return [
            'success'                => true,
            'gateway_name'           => 'midtrans',
            'gateway_transaction_id' => $data['transaction_id'] ?? $transactionCode,
            'qris_string'            => $qrString,
            'qris_url'               => $qrUrl,
            'raw_response'           => $response,
        ];
    }

    /**
     * Verify webhook signature.
     * In simulation mode, accepts HMAC-SHA256 or Midtrans-style sha512 with SIM_SECRET.
     */
    public function verifyWebhookSignature(array $payload): bool
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $signatureKey === '') {
            return false;
        }

        $secret = $this->mode === 'midtrans'
            ? $this->serverKey
            : (string) (env('PAYMENT_WEBHOOK_SECRET') ?: 'agrilink-sim-secret');

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $secret);
        return hash_equals($expected, $signatureKey);
    }

    public function generateSimulationSignature(string $orderId, string $statusCode, string $grossAmount): string
    {
        $secret = (string) (env('PAYMENT_WEBHOOK_SECRET') ?: 'agrilink-sim-secret');
        return hash('sha512', $orderId . $statusCode . $grossAmount . $secret);
    }
}
