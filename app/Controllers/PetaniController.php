<?php

namespace App\Controllers;

use App\Models\EstimateItemModel;
use App\Models\EstimateModel;
use App\Models\FarmModel;
use App\Models\FarmPlanModel;
use App\Models\HarvestListingModel;
use App\Models\HarvestRecordModel;
use App\Models\OrderStatusHistoryModel;
use App\Models\ProductModel;
use App\Models\SalesOrderModel;
use App\Models\SubscriptionModel;
use App\Models\SubscriptionPlanModel;
use App\Models\SupplyOrderItemModel;
use App\Models\SupplyOrderModel;

class PetaniController extends BaseController
{
    public function dashboard()
    {
        $userId = (int) session()->get('user_id');

        $farmModel = new FarmModel();
        $planModel = new FarmPlanModel();
        $estimateModel = new EstimateModel();
        $harvestModel = new HarvestRecordModel();
        $listingModel = new HarvestListingModel();
        $salesOrderModel = new SalesOrderModel();

        $totalFarms = $farmModel->where('owner_id', $userId)->where('status', 'active')->countAllResults();
        $activePlans = $planModel->where('created_by', $userId)->where('status', 'active')->countAllResults();
        $totalHarvest = $harvestModel->selectSum('quantity')->where('farmer_id', $userId)->first()['quantity'] ?? 0;
        $activeListings = $listingModel->where('seller_id', $userId)->where('status', 'active')->countAllResults();

        $recentPlans = $planModel->select('farm_plans.*, farms.name as farm_name')
            ->join('farms', 'farms.id = farm_plans.farm_id')
            ->where('farm_plans.created_by', $userId)
            ->orderBy('farm_plans.created_at', 'DESC')
            ->limit(5)
            ->findAll();

        $recentSales = $salesOrderModel->select('sales_orders.*, users.nama_lengkap as buyer_name')
            ->join('users', 'users.id = sales_orders.buyer_id')
            ->where('sales_orders.seller_id', $userId)
            ->orderBy('sales_orders.created_at', 'DESC')
            ->limit(5)
            ->findAll();

        $latestEstimate = $estimateModel->where('created_by', $userId)->orderBy('created_at', 'DESC')->first();

        return view('petani/dashboard', [
            'title'          => 'Dashboard Petani',
            'subtitle'       => 'Ringkasan usaha tani terintegrasi Anda',
            'totalFarms'     => $totalFarms,
            'activePlans'    => $activePlans,
            'totalHarvest'   => $totalHarvest,
            'activeListings' => $activeListings,
            'recentPlans'    => $recentPlans,
            'recentSales'    => $recentSales,
            'latestEstimate' => $latestEstimate,
        ]);
    }

    public function lahan()
    {
        $userId = (int) session()->get('user_id');
        $farmModel = new FarmModel();
        $planModel = new FarmPlanModel();

        $farms = $farmModel->where('owner_id', $userId)->orderBy('created_at', 'DESC')->findAll();
        $plans = $planModel->select('farm_plans.*, farms.name as farm_name, farms.area_unit')
            ->join('farms', 'farms.id = farm_plans.farm_id')
            ->where('farm_plans.created_by', $userId)
            ->orderBy('farm_plans.created_at', 'DESC')
            ->findAll();

        return view('petani/lahan', [
            'title'    => 'Perencanaan Lahan',
            'subtitle' => 'Kelola profil lahan dan rencana penanaman',
            'farms'    => $farms,
            'plans'    => $plans,
        ]);
    }

    public function storeLahan()
    {
        $rules = [
            'name'      => 'required|min_length[2]|max_length[150]',
            'location'  => 'required|min_length[2]',
            'area_size' => 'required|decimal|greater_than[0]',
            'area_unit' => 'required|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $farmModel = new FarmModel();
        $farmModel->insert([
            'owner_id'  => (int) session()->get('user_id'),
            'name'      => trim((string) $this->request->getPost('name')),
            'location'  => trim((string) $this->request->getPost('location')),
            'area_size' => (float) $this->request->getPost('area_size'),
            'area_unit' => trim((string) $this->request->getPost('area_unit')),
            'status'    => 'active',
        ]);

        return redirect()->to('/petani/lahan')->with('success', 'Profil lahan berhasil ditambahkan.');
    }

    public function archiveLahan(int $id)
    {
        $userId = (int) session()->get('user_id');
        $farmModel = new FarmModel();
        $farm = $farmModel->where('id', $id)->where('owner_id', $userId)->first();

        if (! $farm) {
            return redirect()->to('/petani/lahan')->with('error', 'Lahan tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $farmModel->update($id, ['status' => 'archived']);

        $planModel = new FarmPlanModel();
        $plans = $planModel->where('farm_id', $id)->findAll();
        $planIds = array_column($plans, 'id');

        if (! empty($planIds)) {
            $planModel->whereIn('id', $planIds)->set(['status' => 'archived'])->update();
            (new EstimateModel())->whereIn('farm_plan_id', $planIds)->set(['status' => 'archived'])->update();
        }

        $db->transComplete();

        return redirect()->to('/petani/lahan')->with('success', 'Lahan, rencana penanaman, dan estimasi terkait berhasil diarsipkan.');
    }

    public function storeRencana()
    {
        $userId = (int) session()->get('user_id');
        $rules = [
            'farm_id'               => 'required|integer',
            'commodity'             => 'required|min_length[2]|max_length[100]',
            'planned_area'          => 'required|decimal|greater_than[0]',
            'start_date'            => 'required|valid_date',
            'expected_harvest_date' => 'required|valid_date',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $farmId = (int) $this->request->getPost('farm_id');
        $plannedArea = (float) $this->request->getPost('planned_area');
        $startDate = (string) $this->request->getPost('start_date');
        $harvestDate = (string) $this->request->getPost('expected_harvest_date');

        $farmModel = new FarmModel();
        $farm = $farmModel->where('id', $farmId)->where('owner_id', $userId)->where('status', 'active')->first();
        if (! $farm) {
            return redirect()->back()->withInput()->with('error', 'Lahan tidak valid atau sudah diarsipkan.');
        }

        if ($plannedArea > (float) $farm['area_size']) {
            return redirect()->back()->withInput()->with('error', 'Luas rencana tidak boleh melebihi luas lahan (' . $farm['area_size'] . ' ' . $farm['area_unit'] . ').');
        }

        if (strtotime($harvestDate) < strtotime($startDate)) {
            return redirect()->back()->withInput()->with('error', 'Tanggal perkiraan panen harus setelah tanggal mulai.');
        }

        $planModel = new FarmPlanModel();
        $planModel->insert([
            'farm_id'               => $farmId,
            'created_by'            => $userId,
            'commodity'             => trim((string) $this->request->getPost('commodity')),
            'planned_area'          => $plannedArea,
            'start_date'            => $startDate,
            'expected_harvest_date' => $harvestDate,
            'status'                => 'active',
        ]);

        return redirect()->to('/petani/lahan')->with('success', 'Rencana penanaman berhasil disimpan.');
    }

    public function estimasi()
    {
        $userId = (int) session()->get('user_id');
        $estimateModel = new EstimateModel();
        $itemModel = new EstimateItemModel();
        $planModel = new FarmPlanModel();
        $productModel = new ProductModel();

        $estimates = $estimateModel->select('estimates.*, farm_plans.commodity, farms.name as farm_name')
            ->join('farm_plans', 'farm_plans.id = estimates.farm_plan_id')
            ->join('farms', 'farms.id = farm_plans.farm_id')
            ->where('estimates.created_by', $userId)
            ->where('estimates.status !=', 'archived')
            ->orderBy('estimates.created_at', 'DESC')
            ->findAll();

        $db = \Config\Database::connect();
        $manualActualTotal = 0.0;
        $marketplaceActualTotal = 0.0;
        $countedOrderProductKeys = [];

        foreach ($estimates as &$est) {
            $est['items'] = $itemModel->select('estimate_items.*, products.name as linked_product_name')
                ->join('products', 'products.id = estimate_items.product_id', 'left')
                ->where('estimate_id', $est['id'])
                ->findAll();

            // Hanya hitung pembelian marketplace yang dialokasikan ke estimasi ini (estimate_id)
            $purchasedRows = $db->table('supply_order_items')
                ->select('supply_order_items.product_id, SUM(supply_order_items.quantity) as total_qty, MAX(supply_order_items.unit) as unit, SUM(supply_order_items.subtotal) as total_spent')
                ->join('supply_orders', 'supply_orders.id = supply_order_items.supply_order_id')
                ->where('supply_orders.buyer_id', $userId)
                ->where('supply_orders.estimate_id', $est['id'])
                ->whereNotIn('supply_orders.status', ['dibatalkan', 'ditolak'])
                ->groupBy('supply_order_items.product_id')
                ->get()
                ->getResultArray();

            $purchasedByProduct = [];
            foreach ($purchasedRows as $row) {
                $purchasedByProduct[(int) $row['product_id']] = $row;
            }

            foreach ($est['items'] as &$it) {
                $pid = (int) ($it['product_id'] ?? 0);
                $it['purchased'] = $pid > 0 && isset($purchasedByProduct[$pid]) ? $purchasedByProduct[$pid] : null;
                $key = $est['id'] . '_' . $pid;
                if ($it['purchased'] && ! isset($countedOrderProductKeys[$key])) {
                    $marketplaceActualTotal += (float) $it['purchased']['total_spent'];
                    $countedOrderProductKeys[$key] = true;
                }
                if ($it['actual_cost'] !== null) {
                    $manualActualTotal += (float) $it['actual_cost'];
                }
            }
        }

        $plans = $planModel->select('farm_plans.*, farms.name as farm_name')
            ->join('farms', 'farms.id = farm_plans.farm_id')
            ->where('farm_plans.created_by', $userId)
            ->where('farm_plans.status', 'active')
            ->findAll();

        $marketplaceProducts = $productModel->where('status', 'active')->orderBy('name', 'ASC')->findAll();

        // EST-06: Pengeluaran aktual hanya dari estimasi aktif/final (tidak termasuk yang diarsipkan)
        $actualSpending = $marketplaceActualTotal + $manualActualTotal;

        return view('petani/estimasi', [
            'title'               => 'Estimasi Modal & Kebutuhan',
            'subtitle'            => 'Hitung perkiraan kebutuhan sarana produksi dan biaya usaha tani',
            'estimates'           => $estimates,
            'plans'               => $plans,
            'marketplaceProducts' => $marketplaceProducts,
            'actualSpending'      => $actualSpending,
        ]);
    }

    public function storeEstimasi()
    {
        $userId = (int) session()->get('user_id');
        $rules = [
            'farm_plan_id'         => 'required|integer',
            'item_name'            => 'required|min_length[2]|max_length[150]',
            'category'             => 'required|max_length[50]',
            'quantity'             => 'required|decimal|greater_than[0]',
            'unit'                 => 'required|max_length[20]',
            'estimated_unit_price' => 'required|decimal|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $planId = (int) $this->request->getPost('farm_plan_id');
        $plan = (new FarmPlanModel())->where('id', $planId)->where('created_by', $userId)->first();
        if (! $plan) {
            return redirect()->back()->withInput()->with('error', 'Rencana pertanian tidak ditemukan.');
        }

        $estimateModel = new EstimateModel();
        $existingEstimate = $estimateModel->where('farm_plan_id', $planId)
            ->where('created_by', $userId)
            ->where('status !=', 'archived')
            ->first();
        if ($existingEstimate) {
            return redirect()->back()->withInput()->with('error', 'Estimasi modal untuk rencana penanaman ini sudah ada.');
        }

        $qty = (float) $this->request->getPost('quantity');
        $price = (float) $this->request->getPost('estimated_unit_price');
        $subtotal = $qty * $price;

        $db = \Config\Database::connect();
        $db->transStart();

        $productId = $this->request->getPost('product_id') ? (int) $this->request->getPost('product_id') : null;

        $estimateModel = new EstimateModel();
        $estimateId = $estimateModel->insert([
            'farm_plan_id'         => $planId,
            'created_by'           => $userId,
            'total_estimated_cost' => $subtotal,
            'status'               => 'draft',
            'notes'                => trim((string) $this->request->getPost('notes')),
        ]);

        (new EstimateItemModel())->insert([
            'estimate_id'          => $estimateId,
            'product_id'           => $productId,
            'item_name'            => trim((string) $this->request->getPost('item_name')),
            'category'             => trim((string) $this->request->getPost('category')),
            'quantity'             => $qty,
            'unit'                 => trim((string) $this->request->getPost('unit')),
            'estimated_unit_price' => $price,
            'subtotal'             => $subtotal,
        ]);

        $db->transComplete();

        return redirect()->to('/petani/estimasi')->with('success', 'Estimasi modal berhasil dibuat.');
    }

    public function addEstimasiItem(int $estimateId)
    {
        $userId = (int) session()->get('user_id');
        $estimateModel = new EstimateModel();
        $estimate = $estimateModel->where('id', $estimateId)->where('created_by', $userId)->first();

        if (! $estimate) {
            return redirect()->to('/petani/estimasi')->with('error', 'Estimasi tidak ditemukan.');
        }

        if ($estimate['status'] !== 'draft') {
            return redirect()->to('/petani/estimasi')->with('error', 'Estimasi sudah dikunci (final) dan tidak dapat diubah.');
        }

        $qty = (float) $this->request->getPost('quantity');
        $price = (float) $this->request->getPost('estimated_unit_price');
        if ($qty <= 0 || $price < 0) {
            return redirect()->back()->with('error', 'Jumlah harus positif dan harga tidak boleh negatif.');
        }

        $subtotal = $qty * $price;
        $productId = $this->request->getPost('product_id') ? (int) $this->request->getPost('product_id') : null;

        $db = \Config\Database::connect();
        $db->transStart();

        $itemModel = new EstimateItemModel();
        $itemModel->insert([
            'estimate_id'          => $estimateId,
            'product_id'           => $productId,
            'item_name'            => trim((string) $this->request->getPost('item_name')),
            'category'             => trim((string) $this->request->getPost('category')),
            'quantity'             => $qty,
            'unit'                 => trim((string) $this->request->getPost('unit')),
            'estimated_unit_price' => $price,
            'subtotal'             => $subtotal,
        ]);

        $totalRow = $itemModel->selectSum('subtotal')->where('estimate_id', $estimateId)->first();
        $estimateModel->update($estimateId, ['total_estimated_cost' => (float) ($totalRow['subtotal'] ?? 0)]);

        $db->transComplete();

        return redirect()->to('/petani/estimasi')->with('success', 'Item kebutuhan berhasil ditambahkan.');
    }

    public function deleteEstimasiItem(int $estimateId, int $itemId)
    {
        $userId = (int) session()->get('user_id');
        $estimateModel = new EstimateModel();
        $estimate = $estimateModel->where('id', $estimateId)->where('created_by', $userId)->first();

        if (! $estimate || $estimate['status'] !== 'draft') {
            return redirect()->to('/petani/estimasi')->with('error', 'Estimasi tidak ditemukan atau sudah dikunci.');
        }

        $itemModel = new EstimateItemModel();
        $itemModel->where('id', $itemId)->where('estimate_id', $estimateId)->delete();

        $totalRow = $itemModel->selectSum('subtotal')->where('estimate_id', $estimateId)->first();
        $estimateModel->update($estimateId, ['total_estimated_cost' => (float) ($totalRow['subtotal'] ?? 0)]);

        return redirect()->to('/petani/estimasi')->with('success', 'Item estimasi berhasil dihapus.');
    }

    public function finalizeEstimasi(int $estimateId)
    {
        $userId = (int) session()->get('user_id');
        $estimateModel = new EstimateModel();
        $estimate = $estimateModel->where('id', $estimateId)->where('created_by', $userId)->first();

        if (! $estimate) {
            return redirect()->to('/petani/estimasi')->with('error', 'Estimasi tidak ditemukan.');
        }

        $estimateModel->update($estimateId, ['status' => 'final']);
        return redirect()->to('/petani/estimasi')->with('success', 'Estimasi berhasil dikunci (final).');
    }

    public function updateActualCost(int $estimateId, int $itemId)
    {
        $userId = (int) session()->get('user_id');
        $estimate = (new EstimateModel())->where('id', $estimateId)->where('created_by', $userId)->first();
        if (! $estimate) {
            return redirect()->to('/petani/estimasi')->with('error', 'Estimasi tidak ditemukan.');
        }

        $actualCost = (float) $this->request->getPost('actual_cost');
        if ($actualCost < 0) {
            return redirect()->back()->with('error', 'Pengeluaran aktual tidak boleh negatif.');
        }

        (new EstimateItemModel())->where('id', $itemId)
            ->where('estimate_id', $estimateId)
            ->set(['actual_cost' => $actualCost])
            ->update();

        return redirect()->to('/petani/estimasi')->with('success', 'Pengeluaran aktual berhasil disimpan.');
    }

    public function saprotan()
    {
        $userId = (int) session()->get('user_id');
        $q = trim((string) $this->request->getGet('q'));
        $category = trim((string) $this->request->getGet('category'));

        $productModel = new ProductModel();
        $builder = $productModel->select('products.*, users.nama_lengkap as supplier_name')
            ->join('users', 'users.id = products.supplier_id')
            ->where('products.status', 'active')
            ->where('products.stock >', 0);

        if ($q !== '') {
            $builder->groupStart()
                ->like('products.name', $q)
                ->orLike('products.description', $q)
                ->groupEnd();
        }
        if ($category !== '') {
            $builder->where('products.category', $category);
        }

        $products = $builder->orderBy('products.created_at', 'DESC')->findAll();

        $estimates = (new EstimateModel())->select('estimates.id, farm_plans.commodity, farms.name as farm_name')
            ->join('farm_plans', 'farm_plans.id = estimates.farm_plan_id')
            ->join('farms', 'farms.id = farm_plans.farm_id')
            ->where('estimates.created_by', $userId)
            ->where('estimates.status !=', 'archived')
            ->orderBy('estimates.created_at', 'DESC')
            ->findAll();

        return view('petani/saprotan', [
            'title'     => 'Marketplace Saprotan',
            'subtitle'  => 'Cari dan pesan sarana produksi pertanian dari supplier terverifikasi',
            'products'  => $products,
            'estimates' => $estimates,
            'q'         => $q,
            'category'  => $category,
        ]);
    }

    public function orderSaprotan()
    {
        $userId = (int) session()->get('user_id');
        $productId = (int) $this->request->getPost('product_id');
        $quantity = (float) $this->request->getPost('quantity');
        $address = trim((string) $this->request->getPost('shipping_address'));

        if ($quantity <= 0 || $address === '') {
            return redirect()->back()->with('error', 'Jumlah pesanan harus positif dan alamat pengiriman wajib diisi.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $productModel = new ProductModel();
        $product = $productModel->where('id', $productId)->where('status', 'active')->first();

        if (! $product) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Produk tidak tersedia.');
        }

        if ($quantity > (float) $product['stock']) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Stok tidak mencukupi. Tersedia: ' . $product['stock'] . ' ' . $product['unit']);
        }

        $subtotal = $quantity * (float) $product['price'];
        $orderNumber = 'SUP-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $estimateId = $this->request->getPost('estimate_id') ? (int) $this->request->getPost('estimate_id') : null;
        if ($estimateId !== null) {
            $validEst = (new EstimateModel())->where('id', $estimateId)->where('created_by', $userId)->first();
            if (! $validEst) {
                $estimateId = null;
            }
        }

        $orderModel = new SupplyOrderModel();
        $orderId = $orderModel->insert([
            'order_number'     => $orderNumber,
            'buyer_id'         => $userId,
            'supplier_id'      => (int) $product['supplier_id'],
            'estimate_id'      => $estimateId,
            'subtotal'         => $subtotal,
            'shipping_cost'    => 0,
            'total_amount'     => $subtotal,
            'shipping_address' => $address,
            'notes'            => trim((string) $this->request->getPost('notes')),
            'status'           => 'menunggu_konfirmasi',
        ]);

        (new SupplyOrderItemModel())->insert([
            'supply_order_id' => $orderId,
            'product_id'      => $productId,
            'product_name'    => $product['name'],
            'unit'            => $product['unit'],
            'unit_price'      => (float) $product['price'],
            'quantity'        => $quantity,
            'subtotal'        => $subtotal,
        ]);

        $productModel->update($productId, ['stock' => (float) $product['stock'] - $quantity]);

        $db->transComplete();

        return redirect()->to('/petani/pesanan')->with('success', 'Pesanan saprotan ' . $orderNumber . ' berhasil dibuat.');
    }

    public function panen()
    {
        $userId = (int) session()->get('user_id');
        $harvestModel = new HarvestRecordModel();
        $planModel = new FarmPlanModel();

        $records = $harvestModel->select('harvest_records.*, farm_plans.commodity as plan_commodity, farms.name as farm_name')
            ->join('farm_plans', 'farm_plans.id = harvest_records.farm_plan_id')
            ->join('farms', 'farms.id = farm_plans.farm_id')
            ->where('harvest_records.farmer_id', $userId)
            ->orderBy('harvest_records.harvest_date', 'DESC')
            ->findAll();

        $plans = $planModel->select('farm_plans.*, farms.name as farm_name')
            ->join('farms', 'farms.id = farm_plans.farm_id')
            ->where('farm_plans.created_by', $userId)
            ->whereIn('farm_plans.status', ['active', 'harvested'])
            ->findAll();

        return view('petani/panen', [
            'title'    => 'Pencatatan Panen',
            'subtitle' => 'Rekam hasil panen dan pantau stok tersedia untuk dijual',
            'records'  => $records,
            'plans'    => $plans,
        ]);
    }

    public function storePanen()
    {
        $userId = (int) session()->get('user_id');
        $rules = [
            'farm_plan_id' => 'required|integer',
            'commodity'    => 'required|min_length[2]|max_length[100]',
            'harvest_date' => 'required|valid_date',
            'quantity'     => 'required|decimal|greater_than[0]',
            'unit'         => 'required|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $planId = (int) $this->request->getPost('farm_plan_id');
        $plan = (new FarmPlanModel())->where('id', $planId)->where('created_by', $userId)->first();
        if (! $plan) {
            return redirect()->back()->withInput()->with('error', 'Rencana pertanian tidak valid.');
        }

        (new HarvestRecordModel())->insert([
            'farm_plan_id'     => $planId,
            'farmer_id'        => $userId,
            'commodity'        => trim((string) $this->request->getPost('commodity')),
            'harvest_date'     => (string) $this->request->getPost('harvest_date'),
            'quantity'         => (float) $this->request->getPost('quantity'),
            'quantity_sold'    => 0,
            'unit'             => trim((string) $this->request->getPost('unit')),
            'quality_notes'    => trim((string) $this->request->getPost('quality_notes')),
            'storage_location' => trim((string) $this->request->getPost('storage_location')),
            'status'           => 'stored',
        ]);

        return redirect()->to('/petani/panen')->with('success', 'Catatan hasil panen berhasil disimpan.');
    }

    public function pasar()
    {
        $userId = (int) session()->get('user_id');
        $listingModel = new HarvestListingModel();
        $harvestModel = new HarvestRecordModel();

        $listings = $listingModel->select('harvest_listings.*, harvest_records.commodity, harvest_records.harvest_date')
            ->join('harvest_records', 'harvest_records.id = harvest_listings.harvest_record_id')
            ->where('harvest_listings.seller_id', $userId)
            ->orderBy('harvest_listings.created_at', 'DESC')
            ->findAll();

        $records = $harvestModel->where('farmer_id', $userId)
            ->where('quantity > quantity_sold')
            ->orderBy('harvest_date', 'DESC')
            ->findAll();

        return view('petani/pasar', [
            'title'    => 'Pasar Hasil Tani (Jual)',
            'subtitle' => 'Tawarkan hasil panen Anda kepada buyer di marketplace',
            'listings' => $listings,
            'records'  => $records,
        ]);
    }

    public function createListing()
    {
        $userId = (int) session()->get('user_id');
        $db = \Config\Database::connect();

        $records = $db->table('harvest_records hr')
            ->select('hr.*, fp.commodity as plan_commodity, f.name as farm_name')
            ->join('farm_plans fp', 'fp.id = hr.farm_plan_id', 'left')
            ->join('farms f', 'f.id = fp.farm_id', 'left')
            ->where('hr.farmer_id', $userId)
            ->where('hr.quantity >', 0)
            ->orderBy('hr.harvest_date', 'DESC')
            ->get()
            ->getResultArray();

        $allocatedMap = [];
        if (! empty($records)) {
            $recordIds = array_column($records, 'id');
            $allocatedRows = $db->table('harvest_listings')
                ->select('harvest_record_id, SUM(quantity_available) as total_allocated')
                ->whereIn('harvest_record_id', $recordIds)
                ->whereIn('status', ['active', 'inactive'])
                ->groupBy('harvest_record_id')
                ->get()
                ->getResultArray();

            foreach ($allocatedRows as $row) {
                $allocatedMap[(int) $row['harvest_record_id']] = (float) $row['total_allocated'];
            }
        }

        foreach ($records as &$rec) {
            $total     = (float) $rec['quantity'];
            $sold      = (float) $rec['quantity_sold'];
            $allocated = $allocatedMap[(int) $rec['id']] ?? 0.0;
            $remaining = max(0.0, $total - $sold - $allocated);

            $rec['allocated_qty'] = $allocated;
            $rec['remaining_qty'] = $remaining;
        }
        unset($rec);

        return view('petani/pasar_tambah', [
            'title'    => 'Tambah Penawaran Hasil Panen',
            'subtitle' => 'Pilih catatan panen Anda dan lengkapi informasi penjualan',
            'records'  => $records,
        ]);
    }

    public function storeListing()
    {
        $userId = (int) session()->get('user_id');
        $user = (new \App\Models\UserModel())->find($userId);
        if (! $user || ($user['verification_status'] ?? 'unverified') !== 'verified') {
            return redirect()->to('/profile')->with('error', 'Akun Anda harus terverifikasi KTP oleh Admin sebelum dapat menjual hasil panen.');
        }

        $rules = [
            'harvest_record_id'  => 'required|integer',
            'price_per_unit'     => 'required|decimal|greater_than[0]',
            'quantity_available' => 'required|decimal|greater_than[0]',
            'min_order'          => 'required|decimal|greater_than[0]',
            'location'           => 'permit_empty|max_length[150]',
            'image_file'         => 'permit_empty|max_size[image_file,2048]|is_image[image_file]|mime_in[image_file,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $recordId     = (int) $this->request->getPost('harvest_record_id');
        $qtyAvailable = (float) $this->request->getPost('quantity_available');
        $minOrder     = (float) $this->request->getPost('min_order');

        if ($minOrder > $qtyAvailable) {
            return redirect()->back()->withInput()->with('error', 'Minimal order tidak boleh melebihi jumlah yang dijual.');
        }

        // Handle optional image upload safely
        $imagePath = null;
        $imageFile = $this->request->getFile('image_file');
        if ($imageFile && $imageFile->isValid() && ! $imageFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/harvest_listings';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $newName = $imageFile->getRandomName();
            $imageFile->move($uploadDir, $newName);
            $imagePath = 'uploads/harvest_listings/' . $newName;
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        // Lock harvest_records row to prevent concurrent overselling
        $record = $db->query(
            'SELECT * FROM harvest_records WHERE id = ? AND farmer_id = ? FOR UPDATE',
            [$recordId, $userId]
        )->getRowArray();

        if (! $record) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Catatan panen tidak ditemukan atau bukan milik Anda.');
        }

        $allocatedRow = $db->table('harvest_listings')
            ->selectSum('quantity_available', 'total_allocated')
            ->where('harvest_record_id', $recordId)
            ->whereIn('status', ['active', 'inactive'])
            ->get()
            ->getRowArray();

        $totalPanen     = (float) $record['quantity'];
        $sudahTerjual   = (float) $record['quantity_sold'];
        $sudahDitawar   = (float) ($allocatedRow['total_allocated'] ?? 0);
        $sisaTersedia   = max(0.0, $totalPanen - $sudahTerjual - $sudahDitawar);

        if ($qtyAvailable > $sisaTersedia) {
            $db->transRollback();
            return redirect()->back()->withInput()->with(
                'error',
                'Jumlah ditawarkan melebihi sisa stok panen yang tersedia (' . number_format($sisaTersedia, 2, ',', '.') . ' ' . $record['unit'] . ').'
            );
        }

        $title = trim((string) $this->request->getPost('title'));
        if ($title === '') {
            $title = $record['commodity'] . ' - Panen ' . date('d M Y', strtotime($record['harvest_date']));
        }

        (new HarvestListingModel())->insert([
            'harvest_record_id'  => $recordId,
            'seller_id'          => $userId,
            'title'              => $title,
            'description'        => trim((string) $this->request->getPost('description')),
            'image_path'         => $imagePath,
            'price_per_unit'     => (float) $this->request->getPost('price_per_unit'),
            'quantity_available' => $qtyAvailable,
            'unit'               => $record['unit'],
            'min_order'          => $minOrder,
            'location'           => trim((string) $this->request->getPost('location')) ?: ($record['storage_location'] ?? null),
            'status'             => 'active',
        ]);

        (new HarvestRecordModel())->update($recordId, ['status' => 'listed']);

        if ($db->transStatus() === false) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan penawaran hasil panen.');
        }

        $db->transCommit();

        return redirect()->to('/petani/pasar')->with('success', 'Penawaran hasil panen berhasil dipublikasikan.');
    }

    public function pesanan()
    {
        $userId = (int) session()->get('user_id');
        $supplyOrderModel = new SupplyOrderModel();
        $salesOrderModel = new SalesOrderModel();

        $supplyOrders = $supplyOrderModel->select('supply_orders.*, users.nama_lengkap as supplier_name')
            ->join('users', 'users.id = supply_orders.supplier_id')
            ->where('supply_orders.buyer_id', $userId)
            ->orderBy('supply_orders.created_at', 'DESC')
            ->findAll();

        $salesOrders = $salesOrderModel->select('sales_orders.*, users.nama_lengkap as buyer_name')
            ->join('users', 'users.id = sales_orders.buyer_id')
            ->where('sales_orders.seller_id', $userId)
            ->orderBy('sales_orders.created_at', 'DESC')
            ->findAll();

        return view('petani/pesanan', [
            'title'        => 'Pesanan & Transaksi',
            'subtitle'     => 'Pantau pembelian saprotan dan penjualan hasil panen',
            'supplyOrders' => $supplyOrders,
            'salesOrders'  => $salesOrders,
        ]);
    }

    public function updateSalesOrderStatus(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $newStatus = (string) $this->request->getPost('status');
        $allowed = ['dikonfirmasi', 'diproses', 'dikirim', 'selesai', 'ditolak'];

        if (! in_array($newStatus, $allowed, true)) {
            return redirect()->back()->with('error', 'Status pesanan tidak valid.');
        }

        $salesOrderModel = new SalesOrderModel();
        $order = $salesOrderModel->where('id', $orderId)->where('seller_id', $userId)->first();

        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $oldStatus = $order['status'];
        $salesOrderModel->update($orderId, ['status' => $newStatus]);

        (new OrderStatusHistoryModel())->insert([
            'order_type' => 'sales',
            'order_id'   => $orderId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => $userId,
            'notes'      => 'Diperbarui oleh petani',
        ]);

        return redirect()->to('/petani/pesanan')->with('success', 'Status pesanan penjualan berhasil diperbarui.');
    }

    public function langganan()
    {
        $userId = (int) session()->get('user_id');
        $planModel = new SubscriptionPlanModel();
        $subModel = new SubscriptionModel();

        $plans = $planModel->where('status', 'active')->findAll();
        $activeSub = $subModel->select('subscriptions.*, subscription_plans.name as plan_name, subscription_plans.price, subscription_plans.billing_period')
            ->join('subscription_plans', 'subscription_plans.id = subscriptions.plan_id')
            ->where('subscriptions.user_id', $userId)
            ->where('subscriptions.status', 'active')
            ->orderBy('subscriptions.id', 'DESC')
            ->first();

        return view('petani/langganan', [
            'title'     => 'Status Langganan',
            'subtitle'  => 'Kelola paket keanggotaan AgriLink Anda',
            'plans'     => $plans,
            'activeSub' => $activeSub,
        ]);
    }

    public function subscribe(int $planId)
    {
        $userId = (int) session()->get('user_id');
        $plan = (new SubscriptionPlanModel())->where('id', $planId)->where('status', 'active')->first();
        if (! $plan) {
            return redirect()->back()->with('error', 'Paket langganan tidak ditemukan.');
        }

        $subModel = new SubscriptionModel();
        $subModel->where('user_id', $userId)->where('status', 'active')->set(['status' => 'cancelled'])->update();

        $subModel->insert([
            'user_id'  => $userId,
            'plan_id'  => $planId,
            'status'   => 'active',
            'start_at' => date('Y-m-d H:i:s'),
            'end_at'   => date('Y-m-d H:i:s', strtotime('+30 days')),
        ]);

        return redirect()->to('/petani/langganan')->with('success', 'Paket langganan ' . $plan['name'] . ' berhasil diaktifkan.');
    }

    public function orderDetail(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $order = (new SupplyOrderModel())->select('supply_orders.*, users.nama_lengkap as supplier_name, users.alamat as supplier_address, users.telepon as supplier_phone')
            ->join('users', 'users.id = supply_orders.supplier_id')
            ->where('supply_orders.id', $orderId)
            ->where('supply_orders.buyer_id', $userId)
            ->first();

        if (! $order) {
            return redirect()->to('/petani/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        $items = (new SupplyOrderItemModel())->where('supply_order_id', $orderId)->findAll();
        $tx = (new \App\Models\PaymentTransactionModel())->where('supply_order_id', $orderId)->orderBy('id', 'DESC')->first();
        $proofs = (new \App\Models\PaymentProofModel())->where('supply_order_id', $orderId)->orderBy('id', 'DESC')->findAll();
        $histories = (new OrderStatusHistoryModel())->select('order_status_histories.*, users.nama_lengkap as actor_name')
            ->join('users', 'users.id = order_status_histories.changed_by', 'left')
            ->where('order_type', 'supply')
            ->where('order_id', $orderId)
            ->orderBy('order_status_histories.id', 'DESC')
            ->findAll();

        return view('petani/order_detail', [
            'title'     => 'Detail Pesanan ' . $order['order_number'],
            'subtitle'  => 'Informasi lengkap pesanan, pengiriman, dan pembayaran',
            'order'     => $order,
            'items'     => $items,
            'tx'        => $tx,
            'proofs'    => $proofs,
            'histories' => $histories,
        ]);
    }

    public function cancelOrder(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $orderModel = new SupplyOrderModel();
        $order = $orderModel->where('id', $orderId)->where('buyer_id', $userId)->first();

        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        if (! in_array($order['status'], ['menunggu_konfirmasi'], true) || $order['payment_status'] === 'dibayar') {
            return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah dibayar atau sedang diproses.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $oldStatus = $order['status'];
        $orderModel->update($orderId, [
            'status'         => 'dibatalkan',
            'payment_status' => 'kedaluwarsa',
        ]);

        // Restore product stock
        $items = (new SupplyOrderItemModel())->where('supply_order_id', $orderId)->findAll();
        $productModel = new ProductModel();
        foreach ($items as $item) {
            $prod = $productModel->find((int) $item['product_id']);
            if ($prod) {
                $productModel->update($prod['id'], ['stock' => (float) $prod['stock'] + (float) $item['quantity']]);
            }
        }

        (new OrderStatusHistoryModel())->insert([
            'order_type' => 'supply',
            'order_id'   => $orderId,
            'old_status' => $oldStatus,
            'new_status' => 'dibatalkan',
            'changed_by' => $userId,
            'notes'      => 'Dibatalkan oleh petani',
        ]);

        $db->transComplete();

        return redirect()->to('/petani/pesanan')->with('success', 'Pesanan ' . $order['order_number'] . ' berhasil dibatalkan.');
    }
}
