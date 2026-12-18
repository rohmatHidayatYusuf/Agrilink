<?php

namespace App\Controllers;

use App\Models\AdminAuditLogModel;
use App\Models\HarvestListingModel;
use App\Models\ProductModel;
use App\Models\SalesOrderModel;
use App\Models\SupplyOrderModel;
use App\Models\UserModel;

class AdminController extends BaseController
{
    public function dashboard()
    {
        $userModel = new UserModel();
        $supplyOrderModel = new SupplyOrderModel();
        $salesOrderModel = new SalesOrderModel();

        return view('admin/dashboard', [
            'title'             => 'Dashboard Admin',
            'subtitle'          => 'Pengawasan sistem, pengguna, dan transaksi AgriLink',
            'totalUsers'        => $userModel->countAllResults(),
            'totalSupplyOrders' => $supplyOrderModel->countAllResults(),
            'totalSalesOrders'  => $salesOrderModel->countAllResults(),
            'recentLogs'        => (new AdminAuditLogModel())->select('admin_audit_logs.*, users.nama_lengkap as admin_name')
                ->join('users', 'users.id = admin_audit_logs.admin_id', 'left')
                ->orderBy('admin_audit_logs.id', 'DESC')
                ->limit(10)
                ->findAll(),
        ]);
    }

    public function users()
    {
        $users = (new UserModel())->orderBy('created_at', 'DESC')->findAll();

        return view('admin/users', [
            'title'    => 'Kelola Pengguna',
            'subtitle' => 'Aktifkan atau nonaktifkan akun pengguna AgriLink',
            'users'    => $users,
        ]);
    }

    public function toggleUserStatus(int $id)
    {
        $adminId = (int) session()->get('user_id');
        if ($id === $adminId) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($id);
        if (! $user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $newStatus = $user['status'] === 'active' ? 'suspended' : 'active';
        $userModel->update($id, ['status' => $newStatus]);

        (new AdminAuditLogModel())->insert([
            'admin_id'    => $adminId,
            'action'      => 'toggle_user_status',
            'target_type' => 'user',
            'target_id'   => $id,
            'details'     => 'Status diubah menjadi ' . $newStatus,
        ]);

        return redirect()->to('/admin/users')->with('success', 'Status pengguna berhasil diperbarui.');
    }

    public function verifyUser(int $id)
    {
        $adminId = (int) session()->get('user_id');
        $status = (string) $this->request->getPost('verification_status');
        $notes = trim((string) $this->request->getPost('verification_notes'));

        if (! in_array($status, ['verified', 'rejected'], true)) {
            return redirect()->back()->with('error', 'Status verifikasi tidak valid.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($id);
        if (! $user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $userModel->update($id, [
            'verification_status' => $status,
            'verification_notes'  => $status === 'rejected' ? $notes : null,
        ]);

        (new AdminAuditLogModel())->insert([
            'admin_id'    => $adminId,
            'action'      => 'verify_user_ktp',
            'target_type' => 'user',
            'target_id'   => $id,
            'details'     => 'Verifikasi KTP diubah menjadi ' . $status . ($notes !== '' ? ' (' . $notes . ')' : ''),
        ]);

        return redirect()->to('/admin/users')->with('success', 'Status verifikasi KTP pengguna berhasil diperbarui.');
    }

    public function moderasi()
    {
        $products = (new ProductModel())->select('products.*, users.nama_lengkap as supplier_name')
            ->join('users', 'users.id = products.supplier_id')
            ->orderBy('products.created_at', 'DESC')
            ->findAll();

        $listings = (new HarvestListingModel())->select('harvest_listings.*, users.nama_lengkap as seller_name')
            ->join('users', 'users.id = harvest_listings.seller_id')
            ->orderBy('harvest_listings.created_at', 'DESC')
            ->findAll();

        return view('admin/moderasi', [
            'title'    => 'Moderasi Listing',
            'subtitle' => 'Tinjau dan moderasi produk saprotan serta penawaran hasil panen',
            'products' => $products,
            'listings' => $listings,
        ]);
    }

    public function moderateItem(string $type, int $id)
    {
        $adminId = (int) session()->get('user_id');
        $newStatus = (string) $this->request->getPost('status');
        if (! in_array($newStatus, ['active', 'moderated'], true)) {
            return redirect()->back()->with('error', 'Status moderasi tidak valid.');
        }

        if ($type === 'product') {
            (new ProductModel())->update($id, ['status' => $newStatus]);
        } elseif ($type === 'listing') {
            (new HarvestListingModel())->update($id, ['status' => $newStatus]);
        } else {
            return redirect()->back()->with('error', 'Tipe item tidak valid.');
        }

        (new AdminAuditLogModel())->insert([
            'admin_id'    => $adminId,
            'action'      => 'moderate_' . $type,
            'target_type' => $type,
            'target_id'   => $id,
            'details'     => 'Status diubah menjadi ' . $newStatus,
        ]);

        return redirect()->to('/admin/moderasi')->with('success', 'Status moderasi berhasil diperbarui.');
    }

    public function audit()
    {
        $logs = (new AdminAuditLogModel())->select('admin_audit_logs.*, users.nama_lengkap as admin_name')
            ->join('users', 'users.id = admin_audit_logs.admin_id', 'left')
            ->orderBy('admin_audit_logs.id', 'DESC')
            ->findAll();

        return view('admin/audit', [
            'title'    => 'Audit Log',
            'subtitle' => 'Riwayat aktivitas administratif sistem',
            'logs'     => $logs,
        ]);
    }

    public function transaksi()
    {
        $orders = (new \App\Models\SupplyOrderModel())
            ->select('supply_orders.*, b.nama_lengkap as buyer_name, s.nama_lengkap as supplier_name')
            ->join('users b', 'b.id = supply_orders.buyer_id')
            ->join('users s', 's.id = supply_orders.supplier_id')
            ->orderBy('supply_orders.created_at', 'DESC')
            ->findAll();

        return view('admin/transaksi', [
            'title'    => 'Transaksi & Pembayaran',
            'subtitle' => 'Kelola verifikasi pembayaran transfer bank, pantau QRIS, dan status pesanan',
            'orders'   => $orders,
        ]);
    }

    public function transaksiDetail(int $orderId)
    {
        $order = (new \App\Models\SupplyOrderModel())
            ->select('supply_orders.*, b.nama_lengkap as buyer_name, b.telepon as buyer_phone, s.nama_lengkap as supplier_name')
            ->join('users b', 'b.id = supply_orders.buyer_id')
            ->join('users s', 's.id = supply_orders.supplier_id')
            ->where('supply_orders.id', $orderId)
            ->first();

        if (! $order) {
            return redirect()->to('/admin/transaksi')->with('error', 'Pesanan tidak ditemukan.');
        }

        $items = (new \App\Models\SupplyOrderItemModel())->where('supply_order_id', $orderId)->findAll();
        $tx = (new \App\Models\PaymentTransactionModel())->where('supply_order_id', $orderId)->orderBy('id', 'DESC')->first();
        $proofs = (new \App\Models\PaymentProofModel())->where('supply_order_id', $orderId)->orderBy('id', 'DESC')->findAll();
        $histories = (new \App\Models\OrderStatusHistoryModel())
            ->select('order_status_histories.*, users.nama_lengkap as actor_name')
            ->join('users', 'users.id = order_status_histories.changed_by', 'left')
            ->where('order_type', 'supply')
            ->where('order_id', $orderId)
            ->orderBy('order_status_histories.id', 'DESC')
            ->findAll();

        return view('admin/transaksi_detail', [
            'title'     => 'Detail Transaksi ' . $order['order_number'],
            'subtitle'  => 'Verifikasi pembayaran dan pengelolaan status pesanan',
            'order'     => $order,
            'items'     => $items,
            'tx'        => $tx,
            'proofs'    => $proofs,
            'histories' => $histories,
        ]);
    }

    public function verifyPayment(int $orderId)
    {
        $adminId = (int) session()->get('user_id');
        $action = (string) $this->request->getPost('action'); // approve | reject
        $reason = trim((string) $this->request->getPost('rejection_reason'));

        $orderModel = new \App\Models\SupplyOrderModel();
        $order = $orderModel->find($orderId);
        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['payment_method'] === 'qris') {
            return redirect()->back()->with('error', 'Pembayaran QRIS diverifikasi secara otomatis melalui webhook payment gateway.');
        }

        $txModel = new \App\Models\PaymentTransactionModel();
        $tx = $txModel->where('supply_order_id', $orderId)->orderBy('id', 'DESC')->first();
        $proofModel = new \App\Models\PaymentProofModel();
        $proof = $proofModel->where('supply_order_id', $orderId)->orderBy('id', 'DESC')->first();

        if (! $proof) {
            return redirect()->back()->with('error', 'Belum ada bukti transfer yang diunggah.');
        }

        if ($action === 'approve') {
            $proofModel->update($proof['id'], [
                'verification_status' => 'approved',
                'verified_by'         => $adminId,
                'verified_at'         => date('Y-m-d H:i:s'),
            ]);
            if ($tx) {
                $txModel->update($tx['id'], [
                    'status'  => 'dibayar',
                    'paid_at' => date('Y-m-d H:i:s'),
                ]);
            }
            $orderModel->update($orderId, ['payment_status' => 'dibayar']);
            (new AdminAuditLogModel())->insert([
                'admin_id'    => $adminId,
                'action'      => 'approve_payment',
                'target_type' => 'supply_order',
                'target_id'   => $orderId,
                'details'     => 'Menyetujui bukti transfer untuk pesanan ' . $order['order_number'],
            ]);
            return redirect()->to('/admin/transaksi/' . $orderId)->with('success', 'Pembayaran berhasil disetujui.');
        }

        if ($action === 'reject') {
            if ($reason === '') {
                return redirect()->back()->with('error', 'Alasan penolakan wajib diisi.');
            }
            $proofModel->update($proof['id'], [
                'verification_status' => 'rejected',
                'verified_by'         => $adminId,
                'verified_at'         => date('Y-m-d H:i:s'),
                'rejection_reason'    => $reason,
            ]);
            if ($tx) {
                $txModel->update($tx['id'], ['status' => 'ditolak']);
            }
            $orderModel->update($orderId, ['payment_status' => 'ditolak']);
            (new AdminAuditLogModel())->insert([
                'admin_id'    => $adminId,
                'action'      => 'reject_payment',
                'target_type' => 'supply_order',
                'target_id'   => $orderId,
                'details'     => 'Menolak bukti transfer ' . $order['order_number'] . ': ' . $reason,
            ]);
            return redirect()->to('/admin/transaksi/' . $orderId)->with('success', 'Bukti transfer ditolak.');
        }

        return redirect()->back()->with('error', 'Aksi tidak valid.');
    }

    public function updateOrderStatus(int $orderId)
    {
        $adminId = (int) session()->get('user_id');
        $newStatus = (string) $this->request->getPost('status');
        $allowed = ['menunggu_konfirmasi', 'dikonfirmasi', 'diproses', 'siap_diambil', 'dalam_pengiriman', 'selesai', 'dibatalkan', 'ditolak'];

        if (! in_array($newStatus, $allowed, true)) {
            return redirect()->back()->with('error', 'Status pesanan tidak valid.');
        }

        $orderModel = new \App\Models\SupplyOrderModel();
        $order = $orderModel->find($orderId);
        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $oldStatus = $order['status'];
        $orderModel->update($orderId, ['status' => $newStatus]);

        (new \App\Models\OrderStatusHistoryModel())->insert([
            'order_type' => 'supply',
            'order_id'   => $orderId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => $adminId,
            'notes'      => trim((string) $this->request->getPost('notes')) ?: 'Diperbarui oleh Admin',
        ]);

        return redirect()->to('/admin/transaksi/' . $orderId)->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function rekening()
    {
        $banks = (new \App\Models\BankAccountModel())->findAll();
        $rates = (new \App\Models\ShippingRateModel())->findAll();
        $configModel = new \App\Models\PaymentConfigModel();

        return view('admin/rekening', [
            'title'          => 'Rekening & Konfigurasi Pembayaran',
            'subtitle'       => 'Kelola rekening bank, tarif kurir, dan batas waktu pembayaran',
            'banks'          => $banks,
            'rates'          => $rates,
            'expiryMinutes'  => $configModel->getValue('payment_expiry_minutes', '1440'),
            'qrisExpiry'     => $configModel->getValue('qris_expiry_minutes', '15'),
            'qrisMode'       => $configModel->getValue('qris_mode', 'simulation'),
            'useUniqueCode'  => $configModel->getValue('use_unique_code', '1'),
        ]);
    }

    public function storeBank()
    {
        $bankName = trim((string) $this->request->getPost('bank_name'));
        $accNum   = trim((string) $this->request->getPost('account_number'));
        $accHold  = trim((string) $this->request->getPost('account_holder'));
        $instr    = trim((string) $this->request->getPost('instructions'));

        if ($bankName === '' || $accNum === '' || $accHold === '') {
            return redirect()->back()->with('error', 'Nama bank, nomor rekening, dan nama pemilik wajib diisi.');
        }

        (new \App\Models\BankAccountModel())->insert([
            'bank_name'      => $bankName,
            'account_number' => $accNum,
            'account_holder' => $accHold,
            'instructions'   => $instr,
            'is_active'      => 1,
        ]);

        return redirect()->to('/admin/rekening')->with('success', 'Rekening bank berhasil ditambahkan.');
    }

    public function toggleBank(int $id)
    {
        $model = new \App\Models\BankAccountModel();
        $bank = $model->find($id);
        if ($bank) {
            $model->update($id, ['is_active' => $bank['is_active'] ? 0 : 1]);
        }
        return redirect()->to('/admin/rekening')->with('success', 'Status rekening diperbarui.');
    }

    public function updatePaymentConfig()
    {
        $configModel = new \App\Models\PaymentConfigModel();
        $configModel->setValue('payment_expiry_minutes', (string) max(15, (int) $this->request->getPost('payment_expiry_minutes')));
        $configModel->setValue('qris_expiry_minutes', (string) max(5, (int) $this->request->getPost('qris_expiry_minutes')));
        $configModel->setValue('qris_mode', (string) $this->request->getPost('qris_mode'));
        $configModel->setValue('use_unique_code', $this->request->getPost('use_unique_code') ? '1' : '0');

        return redirect()->to('/admin/rekening')->with('success', 'Konfigurasi pembayaran berhasil disimpan.');
    }

    public function storeShippingRate()
    {
        $courier = trim((string) $this->request->getPost('courier_name'));
        $service = trim((string) $this->request->getPost('service_name'));
        $etd     = trim((string) $this->request->getPost('estimated_days'));
        $cost    = (float) $this->request->getPost('base_cost');

        if ($courier === '' || $service === '' || $etd === '') {
            return redirect()->back()->with('error', 'Data kurir wajib dilengkapi.');
        }

        (new \App\Models\ShippingRateModel())->insert([
            'courier_name'   => $courier,
            'service_name'   => $service,
            'estimated_days' => $etd,
            'base_cost'      => $cost,
            'is_active'      => 1,
        ]);

        return redirect()->to('/admin/rekening')->with('success', 'Tarif pengiriman berhasil ditambahkan.');
    }
}
