<?php

namespace App\Controllers;

use App\Models\SupplyOrderModel;
use App\Models\PaymentTransactionModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class PaymentController extends BaseController
{
    protected $supplyOrderModel;
    protected $paymentTransactionModel;

    public function __construct()
    {
        $this->supplyOrderModel = new SupplyOrderModel();
        $this->paymentTransactionModel = new PaymentTransactionModel();
    }

    /**
     * Menampilkan halaman pembayaran.
     */
    public function pay($orderId = null)
    {
        if (!$orderId) {
            return redirect()->to('/petani/pesanan')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        $order = $this->supplyOrderModel->find($orderId);

        if (!$order) {
            return redirect()->to('/petani/pesanan')
                ->with('error', 'Data pesanan tidak ditemukan.');
        }

        // Pastikan pesanan milik user yang sedang login.
        if ($order['buyer_id'] != session()->get('user_id')) {
            return redirect()->to('/petani/pesanan')
                ->with('error', 'Anda tidak memiliki akses ke pesanan ini.');
        }

        return view('petani/payment', [
            'order' => $order,
        ]);
    }

    /**
     * Menerima notifikasi webhook dari Midtrans.
     */
    public function notification()
    {
        $rawBody = (string) $this->request->getBody();
        $notification = json_decode($rawBody, true);

        if (! is_array($notification)) {
            return $this->response->setStatusCode(400)
                ->setJSON(['message' => 'Invalid notification']);
        }

        // Validasi signature key Midtrans.
        $serverKey = (new \Config\Midtrans())->serverKey;

        $orderId      = (string) ($notification['order_id'] ?? '');
        $statusCode   = (string) ($notification['status_code'] ?? '');
        $grossAmount  = (string) ($notification['gross_amount'] ?? '');
        $signatureKey = (string) ($notification['signature_key'] ?? '');

        $expectedSignature = hash(
            'sha512',
            $orderId . $statusCode . $grossAmount . $serverKey
        );

        if (! hash_equals($expectedSignature, $signatureKey)) {
            return $this->response->setStatusCode(403)
                ->setJSON(['message' => 'Invalid signature']);
        }

        $tx = $this->paymentTransactionModel
            ->where('midtrans_order_id', $orderId)
            ->orWhere('transaction_code', $orderId)
            ->first();

        $transactionStatus = (string) ($notification['transaction_status'] ?? '');
        $fraudStatus       = (string) ($notification['fraud_status'] ?? '');
        $paymentType       = (string) ($notification['payment_type'] ?? '');
        $transactionId     = (string) ($notification['transaction_id'] ?? '');

        $paymentStatus = match ($transactionStatus) {
            'settlement' => 'dibayar',
            'capture'    => ($fraudStatus === 'accept') ? 'dibayar' : 'menunggu_pembayaran',
            'pending'    => 'menunggu_pembayaran',
            'expire'     => 'kedaluwarsa',
            'deny', 'cancel' => 'ditolak',
            'refund'     => 'dikembalikan',
            default      => 'menunggu_pembayaran',
        };

        $db = \Config\Database::connect();
        $db->table('payment_webhook_logs')->insert([
            'payment_transaction_id'  => $tx['id'] ?? null,
            'midtrans_order_id'       => $orderId,
            'midtrans_transaction_id' => $transactionId ?: null,
            'transaction_status'      => $transactionStatus ?: null,
            'fraud_status'            => $fraudStatus ?: null,
            'payment_type'            => $paymentType ?: null,
            'gross_amount'            => is_numeric($grossAmount) ? (float) $grossAmount : null,
            'payload'                 => $rawBody,
            'is_processed'            => $tx ? 1 : 0,
            'processing_message'      => $tx ? 'Processed: ' . $paymentStatus : 'Transaction not found',
            'received_at'             => date('Y-m-d H:i:s'),
        ]);

        if (! $tx) {
            return $this->response->setStatusCode(404)
                ->setJSON(['message' => 'Transaction not found']);
        }

        $this->paymentTransactionModel->update((int) $tx['id'], [
            'status'             => $paymentStatus,
            'transaction_id'     => $transactionId ?: $tx['transaction_id'],
            'payment_type'       => $paymentType ?: $tx['payment_type'],
            'transaction_status' => $transactionStatus ?: $tx['transaction_status'],
            'fraud_status'       => $fraudStatus ?: $tx['fraud_status'],
            'paid_at'            => $paymentStatus === 'dibayar' ? date('Y-m-d H:i:s') : $tx['paid_at'],
            'raw_response'       => $rawBody,
        ]);

        if (! empty($tx['supply_order_id'])) {
            $this->supplyOrderModel->update((int) $tx['supply_order_id'], [
                'payment_status' => $paymentStatus,
            ]);
        }

        return $this->response->setJSON([
            'message' => 'Notification processed successfully',
            'status'  => $paymentStatus,
        ]);
    }

    /**
     * Redirect setelah pembayaran berhasil.
     */
    public function finish()
    {
        return redirect()->to('/petani/pesanan')
            ->with('success', 'Pembayaran berhasil diproses.');
    }

    /**
     * Redirect ketika pembayaran belum selesai.
     */
    public function unfinish()
    {
        return redirect()->to('/petani/pesanan')
            ->with('warning', 'Pembayaran belum diselesaikan.');
    }

    /**
     * Redirect ketika pembayaran mengalami masalah.
     */
    public function error()
    {
        return redirect()->to('/petani/pesanan')
            ->with('error', 'Terjadi masalah pada pembayaran.');
    }
}
