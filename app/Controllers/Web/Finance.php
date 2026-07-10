<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\ExpenseModel;
use App\Models\TransactionModel;
use App\Models\TransactionItemModel;
use App\Models\ProductModel;
use App\Models\RecipeModel;
use App\Models\RawMaterialModel;
use App\Models\OutletModel;
use App\Models\AuditLogModel;
use Exception;

class Finance extends BaseController
{
    private function getTenantId()
    {
        return session()->get('tenant_id');
    }

    private function getUserId()
    {
        return session()->get('user_id');
    }

    private function logAction(string $action, string $module, string $description)
    {
        $auditLogModel = new AuditLogModel();
        $auditLogModel->insert([
            'tenant_id'   => $this->getTenantId(),
            'user_id'     => $this->getUserId(),
            'action'      => $action,
            'module'      => $module,
            'description' => $description,
            'ip_address'  => $this->request->getIPAddress(),
            'user_agent'  => $this->request->getUserAgent()->getAgentString()
        ]);
    }

    public function index()
    {
        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $expenseModel = new ExpenseModel();
        $outletModel = new OutletModel();
        $transactionModel = new TransactionModel();

        // 1. Fetch outlets
        $outlets = $outletModel->where('tenant_id', $tenantId)->findAll();

        // 2. Fetch expenses joined with outlets
        $expenses = $expenseModel->select('expenses.*, outlets.name as outlet_name')
                                 ->join('outlets', 'outlets.id = expenses.outlet_id', 'left')
                                 ->where('expenses.tenant_id', $tenantId)
                                 ->orderBy('expenses.date', 'DESC')
                                 ->findAll();

        // 3. Compute stats
        $totalExpenses = 0;
        foreach ($expenses as $exp) {
            $totalExpenses += (float)$exp['amount'];
        }

        $totalRevenue = 0;
        $completedTransactions = $transactionModel->where('tenant_id', $tenantId)
                                                   ->where('status', 'completed')
                                                   ->findAll();
        foreach ($completedTransactions as $tx) {
            $totalRevenue += (float)$tx['grand_total'];
        }

        $netProfit = $totalRevenue - $totalExpenses;

        $categories = [
            'Gaji Karyawan',
            'Sewa Tempat',
            'Utilitas (Listrik/Air)',
            'Peralatan & Inventaris',
            'Bahan Baku Tambahan',
            'Pemasaran & Iklan',
            'Biaya Transportasi',
            'Lain-lain'
        ];

        $data = [
            'title'         => 'Buku Keuangan & Biaya Operasional',
            'outlets'       => $outlets,
            'expenses'      => $expenses,
            'totalExpenses' => $totalExpenses,
            'totalRevenue'  => $totalRevenue,
            'netProfit'     => $netProfit,
            'categories'    => $categories
        ];

        return view('finance/index', $data);
    }

    public function saveExpense()
    {
        $tenantId = $this->getTenantId();
        $id = $this->request->getVar('id');

        $rules = [
            'outlet_id' => 'required',
            'category'  => 'required',
            'amount'    => 'required|numeric',
            'date'      => 'required|valid_date[Y-m-d]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Input data pengeluaran tidak valid.');
        }

        $expenseModel = new ExpenseModel();
        $data = [
            'tenant_id'   => $tenantId,
            'outlet_id'   => $this->request->getVar('outlet_id'),
            'category'    => $this->request->getVar('category'),
            'amount'      => (float)$this->request->getVar('amount'),
            'description' => $this->request->getVar('description'),
            'date'        => $this->request->getVar('date')
        ];

        try {
            if (!empty($id)) {
                $expenseModel->update($id, $data);
                $this->logAction('update_expense', 'finance', "Memperbarui pengeluaran: {$data['category']} senilai Rp " . number_format($data['amount'], 0));
                return redirect()->to('/finance')->with('success', 'Catatan pengeluaran berhasil diperbarui.');
            } else {
                $data['id'] = 'exp-' . uniqid();
                $expenseModel->insert($data);
                $this->logAction('create_expense', 'finance', "Menambahkan pengeluaran baru: {$data['category']} senilai Rp " . number_format($data['amount'], 0));
                return redirect()->to('/finance')->with('success', 'Catatan pengeluaran baru berhasil disimpan.');
            }
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan pengeluaran: ' . $e->getMessage());
        }
    }

    public function deleteExpense($id)
    {
        $tenantId = $this->getTenantId();
        $expenseModel = new ExpenseModel();
        $expense = $expenseModel->where('tenant_id', $tenantId)->find($id);

        if (!$expense) {
            return redirect()->to('/finance')->with('error', 'Catatan pengeluaran tidak ditemukan.');
        }

        try {
            $expenseModel->delete($id);
            $this->logAction('delete_expense', 'finance', "Menghapus pengeluaran: {$expense['category']} senilai Rp " . number_format($expense['amount'], 0));
            return redirect()->to('/finance')->with('success', 'Catatan pengeluaran berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->to('/finance')->with('error', 'Gagal menghapus pengeluaran: ' . $e->getMessage());
        }
    }

    public function profitLoss()
    {
        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $outletModel = new OutletModel();
        $outlets = $outletModel->where('tenant_id', $tenantId)->findAll();

        $startDate = $this->request->getVar('start_date') ?: date('Y-m-01');
        $endDate = $this->request->getVar('end_date') ?: date('Y-m-d');
        $outletId = $this->request->getVar('outlet_id') ?: 'all';

        $transactionModel = new TransactionModel();
        $expenseModel = new ExpenseModel();

        // 1. Build Query for Revenue (Transactions)
        $txQuery = $transactionModel->where('tenant_id', $tenantId)
                                    ->where('status', 'completed')
                                    ->where('created_at >=', $startDate . ' 00:00:00')
                                    ->where('created_at <=', $endDate . ' 23:59:59');
        
        if ($outletId !== 'all') {
            $txQuery->where('outlet_id', $outletId);
        }
        $transactions = $txQuery->findAll();

        // Calculate Revenue details
        $grossRevenue = 0;
        $totalTaxCollected = 0;
        $totalServiceCharges = 0;
        $totalDiscountsGiven = 0;
        $transactionIds = [];

        foreach ($transactions as $tx) {
            $grossRevenue += (float)$tx['subtotal'];
            $totalTaxCollected += (float)$tx['tax'];
            $totalServiceCharges += (float)$tx['service_charge'];
            $totalDiscountsGiven += (float)$tx['discount'];
            $transactionIds[] = $tx['id'];
        }

        // Net Sales Revenue (Sales subtotal - discounts)
        $netSalesRevenue = $grossRevenue - $totalDiscountsGiven;

        // 2. Calculate HPP (Cost of Goods Sold - COGS)
        $totalCOGS = 0;
        if (!empty($transactionIds)) {
            $txItemModel = new TransactionItemModel();
            $recipeModel = new RecipeModel();
            $rawMaterialModel = new RawMaterialModel();

            $items = $txItemModel->whereIn('transaction_id', $transactionIds)->findAll();
            foreach ($items as $item) {
                // Find recipes/ingredients for this product
                $recipes = $recipeModel->where('product_id', $item['product_id'])->findAll();
                $itemCOGS = 0;
                foreach ($recipes as $rec) {
                    $raw = $rawMaterialModel->find($rec['raw_material_id']);
                    if ($raw) {
                        $itemCOGS += (float)$rec['quantity_required'] * (float)$raw['average_cost'];
                    }
                }
                
                // If product has no recipe, estimate HPP as 35% of price or 0
                if (empty($recipes)) {
                    $itemCOGS = (float)$item['price'] * 0.35; // Default industry standard fallback estimate
                }

                $totalCOGS += $itemCOGS * (int)$item['quantity'];
            }
        }

        // Gross Profit (Net Sales - COGS)
        $grossProfit = $netSalesRevenue - $totalCOGS;

        // 3. Build Query for Operating Expenses
        $expQuery = $expenseModel->where('tenant_id', $tenantId)
                                 ->where('date >=', $startDate)
                                 ->where('date <=', $endDate);
        
        if ($outletId !== 'all') {
            $expQuery->where('outlet_id', $outletId);
        }
        $expenses = $expQuery->findAll();

        // Categorize Expenses
        $expenseCategories = [];
        $totalOperatingExpenses = 0;
        foreach ($expenses as $exp) {
            $cat = $exp['category'];
            if (!isset($expenseCategories[$cat])) {
                $expenseCategories[$cat] = 0;
            }
            $expenseCategories[$cat] += (float)$exp['amount'];
            $totalOperatingExpenses += (float)$exp['amount'];
        }

        // Net Operating Profit (Gross Profit - Operating Expenses)
        $netOperatingProfit = $grossProfit - $totalOperatingExpenses;

        $data = [
            'title'                  => 'Laporan Laba Rugi (Income Statement)',
            'outlets'                => $outlets,
            'selectedOutlet'         => $outletId,
            'startDate'              => $startDate,
            'endDate'                => $endDate,
            'grossRevenue'           => $grossRevenue,
            'totalTaxCollected'      => $totalTaxCollected,
            'totalServiceCharges'    => $totalServiceCharges,
            'totalDiscountsGiven'    => $totalDiscountsGiven,
            'netSalesRevenue'        => $netSalesRevenue,
            'totalCOGS'              => $totalCOGS,
            'grossProfit'            => $grossProfit,
            'expenseCategories'      => $expenseCategories,
            'totalOperatingExpenses' => $totalOperatingExpenses,
            'netOperatingProfit'     => $netOperatingProfit
        ];

        return view('finance/profit_loss', $data);
    }
}
