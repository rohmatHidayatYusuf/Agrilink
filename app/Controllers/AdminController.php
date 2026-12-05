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
}
