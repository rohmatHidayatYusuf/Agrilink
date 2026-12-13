<?php

namespace App\Controllers;

use App\Libraries\MidtransGatewayService;
use App\Models\HarvestListingModel;
use App\Models\HarvestRecordModel;
use App\Models\OrderStatusHistoryModel;
use App\Models\SalesOrderItemModel;
use App\Models\SalesOrderModel;
use Config\Midtrans as MidtransConfig;

class BuyerController extends BaseController
{
    private const CART_SESSION_KEY = 'buyer_cart';
    private const DELIVERY_SHIPPING_FEE = 15000.0;

    protected function getCart(): array
    {
        $cart = session()->get(self::CART_SESSION_KEY);
        return is_array($cart) ? $cart : [];
    }

    protected function saveCart(array $cart): void
    {
        session()->set(self::CART_SESSION_KEY, $cart);
    }

    protected function getCartItemCount(): int
    {
        return count($this->getCart());
    }

    public function dashboard()
    {
        $userId = (int) session()->get('user_id');
        $orderModel = new SalesOrderModel();
        $listingModel = new HarvestListingModel();

        $totalOrders = $orderModel->where('buyer_id', $userId)->countAllResults();
        $activeListings = $listingModel->where('status', 'active')->where('quantity_available >', 0)->countAllResults();
        $recentOrders = $orderModel->select('sales_orders.*, users.nama_lengkap as seller_name')
            ->join('users', 'users.id = sales_orders.seller_id')
            ->where('sales_orders.buyer_id', $userId)
            ->orderBy('sales_orders.created_at', 'DESC')
            ->limit(5)
            ->findAll();

        return view('buyer/dashboard', [
            'title'          => 'Dashboard Buyer',
            'subtitle'       => 'Ringkasan pencarian hasil tani dan pesanan Anda',
            'totalOrders'    => $totalOrders,
            'activeListings' => $activeListings,
            'recentOrders'   => $recentOrders,
        ]);
    }

    public function katalog()
    {
        $q         = trim((string) $this->request->getGet('q'));
        $commodity = trim((string) $this->request->getGet('commodity'));
        $sort      = (string) ($this->request->getGet('sort') ?: 'terbaru');

        $listingModel = new HarvestListingModel();

        $builder = $listingModel->select('harvest_listings.*, harvest_records.commodity, harvest_records.quality_notes, harvest_records.harvest_date, users.nama_lengkap as seller_name')
            ->join('harvest_records', 'harvest_records.id = harvest_listings.harvest_record_id', 'left')
            ->join('users', 'users.id = harvest_listings.seller_id', 'left')
            ->where('harvest_listings.status', 'active')
            ->where('harvest_listings.quantity_available >', 0);

        if ($q !== '') {
            $builder->groupStart()
                ->like('harvest_listings.title', $q)
                ->orLike('harvest_records.commodity', $q)
                ->orLike('users.nama_lengkap', $q)
                ->groupEnd();
        }

        if ($commodity !== '') {
            $builder->where('harvest_records.commodity', $commodity);
        }

        match ($sort) {
            'termurah' => $builder->orderBy('harvest_listings.price_per_unit', 'ASC'),
            'termahal' => $builder->orderBy('harvest_listings.price_per_unit', 'DESC'),
            default    => $builder->orderBy('harvest_listings.created_at', 'DESC'),
        };

        $listings = $builder->paginate(12, 'katalog');
        $pager    = $listingModel->pager;

        $commodities = (new HarvestListingModel())
            ->select('DISTINCT(harvest_records.commodity) as commodity')
            ->join('harvest_records', 'harvest_records.id = harvest_listings.harvest_record_id')
            ->where('harvest_listings.status', 'active')
            ->where('harvest_listings.quantity_available >', 0)
            ->orderBy('harvest_records.commodity', 'ASC')
            ->findAll();

        return view('buyer/katalog', [
            'title'       => 'Katalog Hasil Tani',
            'subtitle'    => 'Temukan dan pesan hasil pertanian langsung dari petani',
            'listings'    => $listings,
            'pager'       => $pager,
            'commodities' => array_column($commodities, 'commodity'),
            'q'           => $q,
            'commodity'   => $commodity,
            'sort'        => $sort,
            'cartCount'   => $this->getCartItemCount(),
        ]);
    }

    public function detail(int $id)
    {
        $listing = (new HarvestListingModel())
            ->select('harvest_listings.*, harvest_records.commodity, harvest_records.quality_notes, harvest_records.harvest_date, harvest_records.storage_location, users.nama_lengkap as seller_name')
            ->join('harvest_records', 'harvest_records.id = harvest_listings.harvest_record_id')
            ->join('users', 'users.id = harvest_listings.seller_id')
            ->where('harvest_listings.id', $id)
            ->first();

        if (! $listing) {
            return redirect()->to('/buyer/katalog')->with('error', 'Produk hasil tani tidak ditemukan.');
        }

        return view('buyer/detail', [
            'title'     => $listing['title'],
            'subtitle'  => 'Detail Produk Hasil Tani',
            'item'      => $listing,
            'cartCount' => $this->getCartItemCount(),
        ]);
    }

    public function cart()
    {
        $rawCart = $this->getCart();
        $items = [];
        $subtotal = 0.0;

        if (! empty($rawCart)) {
            $listingIds = array_keys($rawCart);
            $dbListings = (new HarvestListingModel())
                ->select('harvest_listings.*, harvest_records.commodity, users.nama_lengkap as seller_name')
                ->join('harvest_records', 'harvest_records.id = harvest_listings.harvest_record_id')
                ->join('users', 'users.id = harvest_listings.seller_id')
                ->whereIn('harvest_listings.id', $listingIds)
                ->findAll();

            $listingMap = [];
            foreach ($dbListings as $row) {
                $listingMap[(int) $row['id']] = $row;
            }

            $updatedCart = [];
            foreach ($rawCart as $lid => $entry) {
                $lid = (int) $lid;
                if (! isset($listingMap[$lid])) {
                    continue;
                }
                $row = $listingMap[$lid];
                $avail = (float) $row['quantity_available'];
                $qty   = min((float) ($entry['quantity'] ?? 1), $avail);
                if ($row['status'] !== 'active' || $avail <= 0 || $qty <= 0) {
                    continue;
                }

                $updatedCart[$lid] = ['quantity' => $qty];
                $lineTotal = $qty * (float) $row['price_per_unit'];
                $subtotal += $lineTotal;

                $items[] = [
                    'listing'    => $row,
                    'quantity'   => $qty,
                    'line_total' => $lineTotal,
                ];
            }
            $this->saveCart($updatedCart);
        }

        return view('buyer/keranjang', [
            'title'     => 'Keranjang Belanja',
            'subtitle'  => 'Kelola hasil tani yang akan Anda beli',
            'items'     => $items,
            'subtotal'  => $subtotal,
            'cartCount' => count($items),
        ]);
    }

    public function addToCart()
    {
        $listingId = (int) $this->request->getPost('harvest_listing_id');
        $qty       = (float) $this->request->getPost('quantity');

        if ($listingId <= 0 || $qty <= 0) {
            return redirect()->back()->with('error', 'Jumlah pembelian harus lebih dari 0.');
        }

        $listing = (new HarvestListingModel())
            ->where('id', $listingId)
            ->where('status', 'active')
            ->first();

        if (! $listing || (float) $listing['quantity_available'] <= 0) {
            return redirect()->back()->with('error', 'Produk tidak tersedia atau stok habis.');
        }

        $cart = $this->getCart();
        $existingQty = (float) ($cart[$listingId]['quantity'] ?? 0);
        $newQty = $existingQty + $qty;

        if ($newQty < (float) $listing['min_order']) {
            $newQty = (float) $listing['min_order'];
        }

        if ($newQty > (float) $listing['quantity_available']) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok tersedia (' . $listing['quantity_available'] . ' ' . $listing['unit'] . ').');
        }

        $cart[$listingId] = ['quantity' => $newQty];
        $this->saveCart($cart);

        if ($this->request->getPost('buy_now') === '1') {
            return redirect()->to('/buyer/checkout');
        }

        return redirect()->back()->with('success', '"' . $listing['title'] . '" ditambahkan ke keranjang.');
    }

    public function updateCart()
    {
        $listingId = (int) $this->request->getPost('harvest_listing_id');
        $qty       = (float) $this->request->getPost('quantity');

        $cart = $this->getCart();
        if (! isset($cart[$listingId])) {
            return redirect()->to('/buyer/keranjang');
        }

        if ($qty <= 0) {
            unset($cart[$listingId]);
            $this->saveCart($cart);
            return redirect()->to('/buyer/keranjang')->with('success', 'Produk dihapus dari keranjang.');
        }

        $listing = (new HarvestListingModel())->find($listingId);
        if (! $listing || $listing['status'] !== 'active') {
            unset($cart[$listingId]);
            $this->saveCart($cart);
            return redirect()->to('/buyer/keranjang')->with('error', 'Produk sudah tidak tersedia.');
        }

        if ($qty < (float) $listing['min_order']) {
            return redirect()->to('/buyer/keranjang')->with('error', 'Minimal order adalah ' . $listing['min_order'] . ' ' . $listing['unit']);
        }

        if ($qty > (float) $listing['quantity_available']) {
            return redirect()->to('/buyer/keranjang')->with('error', 'Stok tidak mencukupi. Tersedia: ' . $listing['quantity_available'] . ' ' . $listing['unit']);
        }

        $cart[$listingId] = ['quantity' => $qty];
        $this->saveCart($cart);

        return redirect()->to('/buyer/keranjang')->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function removeFromCart()
    {
        $listingId = (int) $this->request->getPost('harvest_listing_id');
        $cart = $this->getCart();
        unset($cart[$listingId]);
        $this->saveCart($cart);

        return redirect()->to('/buyer/keranjang')->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout()
    {
        $rawCart = $this->getCart();
        if (empty($rawCart)) {
            return redirect()->to('/buyer/katalog')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $listingIds = array_keys($rawCart);
        $dbListings = (new HarvestListingModel())
            ->select('harvest_listings.*, harvest_records.commodity, users.nama_lengkap as seller_name')
            ->join('harvest_records', 'harvest_records.id = harvest_listings.harvest_record_id')
            ->join('users', 'users.id = harvest_listings.seller_id')
            ->whereIn('harvest_listings.id', $listingIds)
            ->findAll();

        $listingMap = [];
        foreach ($dbListings as $row) {
            $listingMap[(int) $row['id']] = $row;
        }

        $groupedBySeller = [];
        $totalSubtotal = 0.0;

        foreach ($rawCart as $lid => $entry) {
            $lid = (int) $lid;
            $row = $listingMap[$lid] ?? null;
            if (! $row || $row['status'] !== 'active') {
                continue;
            }
            $qty = (float) ($entry['quantity'] ?? 0);
            if ($qty <= 0 || $qty > (float) $row['quantity_available']) {
                return redirect()->to('/buyer/keranjang')->with('error', 'Stok untuk "' . $row['title'] . '" tidak mencukupi. Silakan sesuaikan jumlah.');
            }
            $lineTotal = $qty * (float) $row['price_per_unit'];
            $totalSubtotal += $lineTotal;

            $sid = (int) $row['seller_id'];
            if (! isset($groupedBySeller[$sid])) {
                $groupedBySeller[$sid] = [
                    'seller_name' => $row['seller_name'],
                    'items'       => [],
                    'subtotal'    => 0.0,
                ];
            }
            $groupedBySeller[$sid]['items'][] = [
                'listing'    => $row,
                'quantity'   => $qty,
                'line_total' => $lineTotal,
            ];
            $groupedBySeller[$sid]['subtotal'] += $lineTotal;
        }

        if (empty($groupedBySeller)) {
            return redirect()->to('/buyer/katalog')->with('error', 'Tidak ada produk valid untuk di-checkout.');
        }

        return view('buyer/checkout', [
            'title'           => 'Checkout Hasil Tani',
            'subtitle'        => 'Periksa ringkasan pesanan dan lanjutkan pembayaran Midtrans',
            'groupedSellers'  => $groupedBySeller,
            'totalSubtotal'   => $totalSubtotal,
            'deliveryFee'     => self::DELIVERY_SHIPPING_FEE,
            'sellerCount'     => count($groupedBySeller),
            'buyerName'       => (string) session()->get('nama_lengkap'),
            'cartCount'       => count($rawCart),
        ]);
    }

    public function processCheckout()
    {
        $userId         = (int) session()->get('user_id');
        $recipientName  = trim((string) $this->request->getPost('recipient_name'));
        $recipientPhone = trim((string) $this->request->getPost('recipient_phone'));
        $deliveryMethod = (string) ($this->request->getPost('delivery_method') ?: 'delivery');
        $address        = trim((string) $this->request->getPost('delivery_address'));
        $notes          = trim((string) $this->request->getPost('notes'));

        if ($recipientName === '' || $recipientPhone === '') {
            return redirect()->back()->withInput()->with('error', 'Nama penerima dan nomor telepon wajib diisi.');
        }

        if (! in_array($deliveryMethod, ['delivery', 'pickup'], true)) {
            $deliveryMethod = 'delivery';
        }

        if ($deliveryMethod === 'delivery' && $address === '') {
            return redirect()->back()->withInput()->with('error', 'Alamat pengiriman wajib diisi untuk metode pengiriman.');
        }
        if ($deliveryMethod === 'pickup' && $address === '') {
            $address = 'Ambil di lokasi petani (Pickup)';
        }

        $rawCart = $this->getCart();
        if (empty($rawCart)) {
            return redirect()->to('/buyer/katalog')->with('error', 'Keranjang belanja kosong.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        $sellerGroups = [];
        foreach ($rawCart as $lid => $entry) {
            $lid = (int) $lid;
            $qty = (float) ($entry['quantity'] ?? 0);

            $listing = $db->query(
                'SELECT * FROM harvest_listings WHERE id = ? FOR UPDATE',
                [$lid]
            )->getRowArray();

            if (! $listing || $listing['status'] !== 'active') {
                $db->transRollback();
                return redirect()->to('/buyer/keranjang')->with('error', 'Salah satu produk tidak lagi tersedia.');
            }

            if ($qty < (float) $listing['min_order']) {
                $db->transRollback();
                return redirect()->to('/buyer/keranjang')->with('error', 'Jumlah "' . $listing['title'] . '" kurang dari minimal order.');
            }

            if ($qty > (float) $listing['quantity_available']) {
                $db->transRollback();
                return redirect()->to('/buyer/keranjang')->with('error', 'Stok "' . $listing['title'] . '" tidak mencukupi.');
            }

            $sid = (int) $listing['seller_id'];
            $sellerGroups[$sid][] = [
                'listing'  => $listing,
                'quantity' => $qty,
            ];
        }

        $shippingPerOrder = $deliveryMethod === 'delivery' ? self::DELIVERY_SHIPPING_FEE : 0.0;
        $expiresAt        = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $salesOrderModel     = new SalesOrderModel();
        $salesOrderItemModel = new SalesOrderItemModel();
        $listingModel        = new HarvestListingModel();
        $harvestRecordModel  = new HarvestRecordModel();

        $createdOrderIds = [];

        foreach ($sellerGroups as $sellerId => $entries) {
            $subtotal = 0.0;
            foreach ($entries as $e) {
                $subtotal += $e['quantity'] * (float) $e['listing']['price_per_unit'];
            }
            $totalAmount     = $subtotal + $shippingPerOrder;
            $orderNumber     = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
            $midtransOrderId = 'BYR-' . date('YmdHis') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

            try {
                $midtransService = new MidtransGatewayService();
                $snapRes = $midtransService->createTransaction([
                    'transaction_details' => [
                        'order_id'     => $midtransOrderId,
                        'gross_amount' => (int) round($totalAmount),
                    ],
                    'customer_details' => [
                        'first_name' => $recipientName,
                        'phone'      => $recipientPhone,
                        'email'      => (string) (session()->get('email') ?: 'buyer@agrilink.local'),
                    ],
                    'callbacks' => [
                        'finish'   => base_url('buyer/pesanan'),
                        'unfinish' => base_url('buyer/pesanan'),
                        'error'    => base_url('buyer/pesanan'),
                    ],
                    'expiry' => [
                        'unit'     => 'hours',
                        'duration' => 24,
                    ],
                ]);
            } catch (\Throwable $e) {
                $db->transRollback();
                return redirect()->back()->withInput()->with('error', 'Gagal membuat transaksi Midtrans: ' . $e->getMessage());
            }

            $orderId = $salesOrderModel->insert([
                'order_number'      => $orderNumber,
                'buyer_id'          => $userId,
                'seller_id'         => $sellerId,
                'subtotal'          => $subtotal,
                'shipping_cost'     => $shippingPerOrder,
                'total_amount'      => $totalAmount,
                'recipient_name'    => $recipientName,
                'recipient_phone'   => $recipientPhone,
                'delivery_method'   => $deliveryMethod,
                'delivery_address'  => $address,
                'notes'             => $notes,
                'payment_method'    => 'midtrans',
                'payment_status'    => 'menunggu_pembayaran',
                'midtrans_order_id' => $midtransOrderId,
                'snap_token'        => $snapRes['token'],
                'redirect_url'      => $snapRes['redirect_url'],
                'transaction_status'=> 'pending',
                'expires_at'        => $expiresAt,
                'raw_response'      => json_encode($snapRes),
                'status'            => 'menunggu_pembayaran',
            ], true);

            foreach ($entries as $e) {
                $l = $e['listing'];
                $q = $e['quantity'];
                $lineTotal = $q * (float) $l['price_per_unit'];

                $salesOrderItemModel->insert([
                    'sales_order_id'     => $orderId,
                    'harvest_listing_id' => (int) $l['id'],
                    'harvest_record_id'  => (int) $l['harvest_record_id'],
                    'title'              => $l['title'],
                    'unit'               => $l['unit'],
                    'unit_price'         => (float) $l['price_per_unit'],
                    'quantity'           => $q,
                    'subtotal'           => $lineTotal,
                ]);

                $newAvail = max(0.0, (float) $l['quantity_available'] - $q);
                $listingModel->update((int) $l['id'], [
                    'quantity_available' => $newAvail,
                    'status'             => $newAvail <= 0 ? 'sold_out' : 'active',
                ]);

                $rec = $db->query(
                    'SELECT * FROM harvest_records WHERE id = ? FOR UPDATE',
                    [(int) $l['harvest_record_id']]
                )->getRowArray();

                if ($rec) {
                    $harvestRecordModel->update((int) $rec['id'], [
                        'quantity_sold' => (float) $rec['quantity_sold'] + $q,
                    ]);
                }
            }

            $createdOrderIds[] = $orderId;
        }

        if ($db->transStatus() === false) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal memproses pesanan.');
        }

        $db->transCommit();
        $this->saveCart([]);

        $firstOrderId = $createdOrderIds[0];
        if (count($createdOrderIds) > 1) {
            session()->setFlashdata('success', count($createdOrderIds) . ' pesanan terpisah per petani berhasil dibuat. Silakan selesaikan pembayaran.');
        }

        return redirect()->to('/buyer/payment/' . $firstOrderId);
    }

    public function payment(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $order = (new SalesOrderModel())
            ->select('sales_orders.*, users.nama_lengkap as seller_name')
            ->join('users', 'users.id = sales_orders.seller_id')
            ->where('sales_orders.id', $orderId)
            ->where('sales_orders.buyer_id', $userId)
            ->first();

        if (! $order) {
            return redirect()->to('/buyer/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        $synced = $this->syncSalesOrderMidtransStatus($order);
        if ($synced !== null) {
            $order = (new SalesOrderModel())
                ->select('sales_orders.*, users.nama_lengkap as seller_name')
                ->join('users', 'users.id = sales_orders.seller_id')
                ->where('sales_orders.id', $orderId)
                ->first();
        }

        $items = (new SalesOrderItemModel())->where('sales_order_id', $orderId)->findAll();
        $midtransConfig = new MidtransConfig();

        return view('buyer/payment', [
            'title'                => 'Pembayaran Hasil Tani',
            'subtitle'             => 'Selesaikan pembayaran untuk pesanan ' . $order['order_number'],
            'order'                => $order,
            'items'                => $items,
            'midtransClientKey'    => $midtransConfig->clientKey,
            'midtransIsProduction' => $midtransConfig->isProduction,
            'cartCount'            => $this->getCartItemCount(),
        ]);
    }

    public function checkPaymentStatus(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $order = (new SalesOrderModel())
            ->where('id', $orderId)
            ->where('buyer_id', $userId)
            ->first();

        if (! $order) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        $synced = $this->syncSalesOrderMidtransStatus($order);
        if ($synced !== null) {
            $order = (new SalesOrderModel())->find($orderId);
        }

        return $this->response->setJSON([
            'payment_status' => $order['payment_status'],
            'order_status'   => $order['status'],
        ]);
    }

    public function confirmation(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $order = (new SalesOrderModel())
            ->select('sales_orders.*, users.nama_lengkap as seller_name')
            ->join('users', 'users.id = sales_orders.seller_id')
            ->where('sales_orders.id', $orderId)
            ->where('sales_orders.buyer_id', $userId)
            ->first();

        if (! $order) {
            return redirect()->to('/buyer/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        $synced = $this->syncSalesOrderMidtransStatus($order);
        if ($synced !== null) {
            $order = (new SalesOrderModel())
                ->select('sales_orders.*, users.nama_lengkap as seller_name')
                ->join('users', 'users.id = sales_orders.seller_id')
                ->where('sales_orders.id', $orderId)
                ->first();
        }

        $items = (new SalesOrderItemModel())->where('sales_order_id', $orderId)->findAll();

        return view('buyer/payment_confirmation', [
            'title'     => 'Konfirmasi Pembayaran',
            'subtitle'  => 'Ringkasan pembayaran pesanan hasil tani',
            'order'     => $order,
            'items'     => $items,
            'cartCount' => $this->getCartItemCount(),
        ]);
    }

    public function placeOrder()
    {
        // Pertahankan endpoint lama dengan mengarahkan melalui keranjang & checkout Midtrans
        return $this->addToCart();
    }

    public function pesanan()
    {
        $userId = (int) session()->get('user_id');
        $orders = (new SalesOrderModel())->select('sales_orders.*, users.nama_lengkap as seller_name')
            ->join('users', 'users.id = sales_orders.seller_id')
            ->where('sales_orders.buyer_id', $userId)
            ->orderBy('sales_orders.created_at', 'DESC')
            ->findAll();

        return view('buyer/pesanan', [
            'title'     => 'Pesanan Saya',
            'subtitle'  => 'Pantau status pembelian hasil pertanian Anda',
            'orders'    => $orders,
            'cartCount' => $this->getCartItemCount(),
        ]);
    }

    public function orderDetail(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $order = (new SalesOrderModel())->select('sales_orders.*, users.nama_lengkap as seller_name')
            ->join('users', 'users.id = sales_orders.seller_id')
            ->where('sales_orders.id', $orderId)
            ->where('sales_orders.buyer_id', $userId)
            ->first();

        if (! $order) {
            return redirect()->to('/buyer/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        if (($order['payment_status'] ?? '') === 'menunggu_pembayaran') {
            $synced = $this->syncSalesOrderMidtransStatus($order);
            if ($synced !== null) {
                $order = (new SalesOrderModel())->select('sales_orders.*, users.nama_lengkap as seller_name')
                    ->join('users', 'users.id = sales_orders.seller_id')
                    ->where('sales_orders.id', $orderId)
                    ->first();
            }
        }

        $items = (new SalesOrderItemModel())->where('sales_order_id', $orderId)->findAll();
        $history = (new OrderStatusHistoryModel())
            ->where('order_type', 'sales')
            ->where('order_id', $orderId)
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('buyer/order_detail', [
            'title'     => 'Detail Pesanan ' . $order['order_number'],
            'subtitle'  => 'Informasi lengkap transaksi hasil tani',
            'order'     => $order,
            'items'     => $items,
            'history'   => $history,
            'cartCount' => $this->getCartItemCount(),
        ]);
    }

    public function completeOrder(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $salesOrderModel = new SalesOrderModel();
        $order = $salesOrderModel->where('id', $orderId)->where('buyer_id', $userId)->first();

        if (! $order) {
            return redirect()->to('/buyer/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['status'] !== 'dikirim') {
            return redirect()->back()->with('error', 'Hanya pesanan yang sedang dikirim yang dapat diselesaikan.');
        }

        $salesOrderModel->update($orderId, ['status' => 'selesai']);
        (new OrderStatusHistoryModel())->insert([
            'order_type' => 'sales',
            'order_id'   => $orderId,
            'old_status' => 'dikirim',
            'new_status' => 'selesai',
            'changed_by' => $userId,
            'notes'      => 'Pesanan dikonfirmasi selesai oleh buyer',
        ]);

        return redirect()->to('/buyer/pesanan/' . $orderId)->with('success', 'Pesanan telah ditandai selesai. Terima kasih!');
    }

    protected function syncSalesOrderMidtransStatus(array $order): ?string
    {
        if (($order['payment_status'] ?? '') !== 'menunggu_pembayaran') {
            return null;
        }

        $midtransOrderId = (string) ($order['midtrans_order_id'] ?? '');
        if ($midtransOrderId === '') {
            return null;
        }

        try {
            $statusRes = (new MidtransGatewayService())->getTransactionStatus($midtransOrderId);
            $transactionStatus = (string) ($statusRes->transaction_status ?? '');
            $fraudStatus       = (string) ($statusRes->fraud_status ?? '');
            $paymentType       = (string) ($statusRes->payment_type ?? '');
            $transactionId     = (string) ($statusRes->transaction_id ?? '');

            $newPayStatus = match ($transactionStatus) {
                'settlement'     => 'dibayar',
                'capture'        => ($fraudStatus === 'accept') ? 'dibayar' : 'menunggu_pembayaran',
                'pending'        => 'menunggu_pembayaran',
                'expire'         => 'kedaluwarsa',
                'deny', 'cancel' => 'ditolak',
                'refund'         => 'dikembalikan',
                default          => $order['payment_status'],
            };

            if ($newPayStatus !== $order['payment_status']) {
                $updateData = [
                    'payment_status'     => $newPayStatus,
                    'transaction_id'     => $transactionId ?: ($order['transaction_id'] ?? null),
                    'payment_type'       => $paymentType ?: ($order['payment_type'] ?? null),
                    'transaction_status' => $transactionStatus ?: ($order['transaction_status'] ?? null),
                    'fraud_status'       => $fraudStatus ?: ($order['fraud_status'] ?? null),
                    'paid_at'            => $newPayStatus === 'dibayar' ? date('Y-m-d H:i:s') : ($order['paid_at'] ?? null),
                    'raw_response'       => json_encode($statusRes),
                ];

                if ($newPayStatus === 'dibayar' && in_array($order['status'], ['menunggu_pembayaran', 'menunggu_konfirmasi'], true)) {
                    $updateData['status'] = 'diproses';
                } elseif (in_array($newPayStatus, ['kedaluwarsa', 'ditolak'], true)) {
                    $updateData['status'] = 'dibatalkan';
                    $this->restoreSalesOrderStock((int) $order['id']);
                }

                (new SalesOrderModel())->update((int) $order['id'], $updateData);
            }

            return $newPayStatus;
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function restoreSalesOrderStock(int $salesOrderId): void
    {
        $items = (new SalesOrderItemModel())->where('sales_order_id', $salesOrderId)->findAll();
        $listingModel = new HarvestListingModel();
        $recordModel  = new HarvestRecordModel();

        foreach ($items as $item) {
            $listing = $listingModel->find((int) $item['harvest_listing_id']);
            if ($listing) {
                $newAvail = (float) $listing['quantity_available'] + (float) $item['quantity'];
                $listingModel->update((int) $listing['id'], [
                    'quantity_available' => $newAvail,
                    'status'             => $newAvail > 0 ? 'active' : $listing['status'],
                ]);
            }
            $record = $recordModel->find((int) $item['harvest_record_id']);
            if ($record) {
                $recordModel->update((int) $record['id'], [
                    'quantity_sold' => max(0.0, (float) $record['quantity_sold'] - (float) $item['quantity']),
                ]);
            }
        }
    }
}
