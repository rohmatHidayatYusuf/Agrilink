<?php

namespace App\Controllers;

use App\Models\OrderStatusHistoryModel;
use App\Models\ProductModel;
use App\Models\SupplyOrderModel;

class SupplierController extends BaseController
{
    public function dashboard()
    {
        $userId = (int) session()->get('user_id');
        $productModel = new ProductModel();
        $orderModel = new SupplyOrderModel();

        $totalProducts = $productModel->where('supplier_id', $userId)->where('status', 'active')->countAllResults();
        $pendingOrders = $orderModel->where('supplier_id', $userId)->where('status', 'menunggu_konfirmasi')->countAllResults();
        $totalOrders = $orderModel->where('supplier_id', $userId)->countAllResults();
        $recentOrders = $orderModel->select('supply_orders.*, users.nama_lengkap as buyer_name')
            ->join('users', 'users.id = supply_orders.buyer_id')
            ->where('supply_orders.supplier_id', $userId)
            ->orderBy('supply_orders.created_at', 'DESC')
            ->limit(5)
            ->findAll();

        return view('supplier/dashboard', [
            'title'         => 'Dashboard Supplier',
            'subtitle'      => 'Ringkasan katalog saprotan dan pesanan masuk',
            'totalProducts' => $totalProducts,
            'pendingOrders' => $pendingOrders,
            'totalOrders'   => $totalOrders,
            'recentOrders'  => $recentOrders,
        ]);
    }

    public function katalog()
    {
        $userId = (int) session()->get('user_id');
        $products = (new ProductModel())->where('supplier_id', $userId)->orderBy('created_at', 'DESC')->findAll();

        return view('supplier/katalog', [
            'title'    => 'Katalog Produk Saprotan',
            'subtitle' => 'Kelola produk, harga, dan ketersediaan stok',
            'products' => $products,
        ]);
    }

    public function createProduct()
    {
        return view('supplier/katalog_tambah', [
            'title'    => 'Tambah Produk Saprotan',
            'subtitle' => 'Lengkapi informasi produk seperti di Seller Center',
        ]);
    }

    public function storeProduct()
    {
        $userId = (int) session()->get('user_id');
        $user = (new \App\Models\UserModel())->find($userId);
        if (! $user || ($user['verification_status'] ?? 'unverified') !== 'verified') {
            return redirect()->to('/profile')->with('error', 'Akun Anda harus terverifikasi KTP oleh Admin sebelum dapat mengupload produk.');
        }

        $rules = [
            'name'     => 'required|min_length[2]|max_length[150]',
            'category' => 'required|max_length[50]',
            'price'    => 'required|decimal|greater_than[0]',
            'unit'     => 'required|max_length[20]',
            'stock'    => 'required|decimal|greater_than_equal_to[0]',
            'image'    => 'permit_empty|is_image[image]|max_size[image,2048]|ext_in[image,jpg,jpeg,png,webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imagePath = $this->handleProductImageUpload();

        $description = trim((string) $this->request->getPost('description'));
        $metaLines = [];
        $brand = trim((string) $this->request->getPost('brand'));
        $condition = trim((string) $this->request->getPost('condition'));
        $sku = trim((string) $this->request->getPost('sku'));
        $minOrder = trim((string) $this->request->getPost('min_order'));
        $weight = trim((string) $this->request->getPost('weight'));

        if ($brand !== '') {
            $metaLines[] = 'Merek: ' . $brand;
        }
        if ($condition !== '') {
            $metaLines[] = 'Kondisi: ' . $condition;
        }
        if ($sku !== '') {
            $metaLines[] = 'SKU: ' . $sku;
        }
        if ($minOrder !== '') {
            $metaLines[] = 'Min. Pembelian: ' . $minOrder;
        }
        if ($weight !== '') {
            $metaLines[] = 'Berat: ' . $weight . ' gram';
        }
        if ($metaLines !== []) {
            $description = ($description !== '' ? $description . "\n\n" : '') . implode(' | ', $metaLines);
        }

        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }

        (new ProductModel())->insert([
            'supplier_id' => $userId,
            'name'        => trim((string) $this->request->getPost('name')),
            'category'    => trim((string) $this->request->getPost('category')),
            'description' => $description,
            'price'       => (float) $this->request->getPost('price'),
            'unit'        => trim((string) $this->request->getPost('unit')),
            'stock'       => (float) $this->request->getPost('stock'),
            'image'       => $imagePath,
            'status'      => $status,
        ]);

        return redirect()->to('/supplier/katalog')->with('success', 'Produk berhasil ditambahkan ke katalog.');
    }

    public function updateProduct(int $id)
    {
        $userId = (int) session()->get('user_id');
        $productModel = new ProductModel();
        $product = $productModel->where('id', $id)->where('supplier_id', $userId)->first();

        if (! $product) {
            return redirect()->to('/supplier/katalog')->with('error', 'Produk tidak ditemukan.');
        }

        if (! $this->validate([
            'image' => 'permit_empty|is_image[image]|max_size[image,2048]|ext_in[image,jpg,jpeg,png,webp]',
        ])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $price = (float) $this->request->getPost('price');
        $stock = (float) $this->request->getPost('stock');
        $status = (string) $this->request->getPost('status');

        if ($price <= 0 || $stock < 0 || ! in_array($status, ['active', 'inactive'], true)) {
            return redirect()->back()->with('error', 'Data pembaruan produk tidak valid.');
        }

        $updateData = [
            'price'  => $price,
            'stock'  => $stock,
            'status' => $status,
        ];

        $newImagePath = $this->handleProductImageUpload();
        if ($newImagePath !== null) {
            $updateData['image'] = $newImagePath;
        }

        $productModel->update($id, $updateData);

        return redirect()->to('/supplier/katalog')->with('success', 'Produk berhasil diperbarui.');
    }

    private function handleProductImageUpload(): ?string
    {
        $file = $this->request->getFile('image');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'products';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        return 'uploads/products/' . $newName;
    }

    public function pesanan()
    {
        $userId = (int) session()->get('user_id');
        $orders = (new SupplyOrderModel())->select('supply_orders.*, users.nama_lengkap as buyer_name')
            ->join('users', 'users.id = supply_orders.buyer_id')
            ->where('supply_orders.supplier_id', $userId)
            ->orderBy('supply_orders.created_at', 'DESC')
            ->findAll();

        return view('supplier/pesanan', [
            'title'    => 'Pesanan Masuk',
            'subtitle' => 'Kelola dan perbarui status pemenuhan pesanan',
            'orders'   => $orders,
        ]);
    }

    public function updateOrderStatus(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $newStatus = (string) $this->request->getPost('status');
        $allowed = ['dikonfirmasi', 'diproses', 'dikemas', 'siap_diambil', 'dalam_pengiriman', 'selesai', 'ditolak'];

        if (! in_array($newStatus, $allowed, true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $orderModel = new SupplyOrderModel();
        $order = $orderModel->where('id', $orderId)->where('supplier_id', $userId)->first();

        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $oldStatus = $order['status'];
        $updateData = ['status' => $newStatus];
        $trackingNumber = trim((string) $this->request->getPost('tracking_number'));
        if ($trackingNumber !== '') {
            $updateData['tracking_number'] = $trackingNumber;
        }
        if ($newStatus === 'dalam_pengiriman' && empty($order['shipped_at'])) {
            $updateData['shipped_at'] = date('Y-m-d H:i:s');
        }

        $orderModel->update($orderId, $updateData);

        (new OrderStatusHistoryModel())->insert([
            'order_type' => 'supply',
            'order_id'   => $orderId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => $userId,
            'notes'      => 'Diperbarui oleh supplier',
        ]);

        return redirect()->to('/supplier/pesanan')->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
