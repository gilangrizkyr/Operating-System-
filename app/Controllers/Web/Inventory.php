<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\RawMaterialModel;
use App\Models\RecipeModel;
use App\Models\UnitModel;
use App\Models\AuditLogModel;
use Exception;

class Inventory extends BaseController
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

        $productModel = new ProductModel();
        $rawMaterialModel = new RawMaterialModel();
        $unitModel = new UnitModel();
        $recipeModel = new RecipeModel();

        // 1. Fetch products
        $products = $productModel->where('tenant_id', $tenantId)->findAll();

        // 2. Fetch raw materials with units abbreviation
        $rawMaterials = $rawMaterialModel->select('raw_materials.*, units.name as unit_name, units.abbreviation as unit_abbr')
                                         ->join('units', 'units.id = raw_materials.unit_id', 'left')
                                         ->where('raw_materials.tenant_id', $tenantId)
                                         ->findAll();

        // 3. Fetch units
        $units = $unitModel->where('tenant_id', $tenantId)->findAll();

        // 4. Fetch recipes with product & raw material names
        $recipes = $recipeModel->select('recipes.*, products.name as product_name, raw_materials.name as raw_material_name, units.abbreviation as unit_abbr')
                              ->join('products', 'products.id = recipes.product_id')
                              ->join('raw_materials', 'raw_materials.id = recipes.raw_material_id')
                              ->join('units', 'units.id = raw_materials.unit_id', 'left')
                              ->where('products.tenant_id', $tenantId)
                              ->findAll();

        $data = [
            'title'        => 'Manajemen Inventori & BOM',
            'products'     => $products,
            'rawMaterials' => $rawMaterials,
            'units'        => $units,
            'recipes'      => $recipes
        ];

        return view('inventory/index', $data);
    }

    public function saveProduct()
    {
        $tenantId = $this->getTenantId();
        $id = $this->request->getVar('id');

        $rules = [
            'name'  => 'required|min_length[3]',
            'price' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Input tidak valid.');
        }

        $productModel = new ProductModel();
        $data = [
            'tenant_id'      => $tenantId,
            'name'           => $this->request->getVar('name'),
            'sku'            => $this->request->getVar('sku'),
            'barcode'        => $this->request->getVar('barcode'),
            'category'       => $this->request->getVar('category'),
            'price'          => (float)$this->request->getVar('price'),
            'is_track_stock' => $this->request->getVar('is_track_stock') ? 1 : 0
        ];

        try {
            if (!empty($id)) {
                // Update
                $productModel->update($id, $data);
                $this->logAction('update_product', 'inventory', "Memperbarui produk: " . $data['name']);
                return redirect()->to('/inventory')->with('success', 'Produk berhasil diperbarui.');
            } else {
                // Insert
                $data['id'] = 'prod-' . uniqid();
                $data['current_stock'] = (float)($this->request->getVar('current_stock') ?? 0.00);
                $productModel->insert($data);
                $this->logAction('create_product', 'inventory', "Membuat produk baru: " . $data['name']);
                return redirect()->to('/inventory')->with('success', 'Produk baru berhasil ditambahkan.');
            }
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan produk: ' . $e->getMessage());
        }
    }

    public function deleteProduct($id)
    {
        $tenantId = $this->getTenantId();
        $productModel = new ProductModel();
        $product = $productModel->where('tenant_id', $tenantId)->find($id);

        if (!$product) {
            return redirect()->to('/inventory')->with('error', 'Produk tidak ditemukan.');
        }

        try {
            $productModel->delete($id);
            $this->logAction('delete_product', 'inventory', "Menghapus produk: " . $product['name']);
            return redirect()->to('/inventory')->with('success', 'Produk berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->to('/inventory')->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }

    public function saveRawMaterial()
    {
        $tenantId = $this->getTenantId();
        $id = $this->request->getVar('id');

        $rules = [
            'name'    => 'required|min_length[3]',
            'unit_id' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Input tidak valid.');
        }

        $rawMaterialModel = new RawMaterialModel();
        $data = [
            'tenant_id'    => $tenantId,
            'name'         => $this->request->getVar('name'),
            'sku'          => $this->request->getVar('sku'),
            'unit_id'      => $this->request->getVar('unit_id'),
            'min_stock'    => (float)$this->request->getVar('min_stock'),
            'average_cost' => (float)$this->request->getVar('average_cost')
        ];

        try {
            if (!empty($id)) {
                $rawMaterialModel->update($id, $data);
                $this->logAction('update_raw_material', 'inventory', "Memperbarui bahan baku: " . $data['name']);
                return redirect()->to('/inventory')->with('success', 'Bahan baku berhasil diperbarui.');
            } else {
                $data['id'] = 'raw-' . uniqid();
                $data['current_stock'] = (float)($this->request->getVar('current_stock') ?? 0.00);
                $rawMaterialModel->insert($data);
                $this->logAction('create_raw_material', 'inventory', "Membuat bahan baku baru: " . $data['name']);
                return redirect()->to('/inventory')->with('success', 'Bahan baku baru berhasil ditambahkan.');
            }
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan bahan baku: ' . $e->getMessage());
        }
    }

    public function deleteRawMaterial($id)
    {
        $tenantId = $this->getTenantId();
        $rawMaterialModel = new RawMaterialModel();
        $raw = $rawMaterialModel->where('tenant_id', $tenantId)->find($id);

        if (!$raw) {
            return redirect()->to('/inventory')->with('error', 'Bahan baku tidak ditemukan.');
        }

        try {
            $rawMaterialModel->delete($id);
            $this->logAction('delete_raw_material', 'inventory', "Menghapus bahan baku: " . $raw['name']);
            return redirect()->to('/inventory')->with('success', 'Bahan baku berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->to('/inventory')->with('error', 'Gagal menghapus bahan baku: ' . $e->getMessage());
        }
    }

    public function saveRecipe()
    {
        $rules = [
            'product_id'        => 'required',
            'raw_material_id'   => 'required',
            'quantity_required' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Input resep tidak valid.');
        }

        $recipeModel = new RecipeModel();
        $id = $this->request->getVar('id');
        $data = [
            'product_id'        => $this->request->getVar('product_id'),
            'raw_material_id'   => $this->request->getVar('raw_material_id'),
            'quantity_required' => (float)$this->request->getVar('quantity_required')
        ];

        try {
            if (!empty($id)) {
                $recipeModel->update($id, $data);
                $this->logAction('update_recipe', 'inventory', "Memperbarui resep");
                return redirect()->to('/inventory')->with('success', 'Item resep berhasil diperbarui.');
            } else {
                $data['id'] = 'rec-' . uniqid();
                $recipeModel->insert($data);
                $this->logAction('create_recipe', 'inventory', "Menambahkan bahan resep");
                return redirect()->to('/inventory')->with('success', 'Bahan resep berhasil ditambahkan.');
            }
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan resep: ' . $e->getMessage());
        }
    }

    public function deleteRecipe($id)
    {
        $recipeModel = new RecipeModel();
        try {
            $recipeModel->delete($id);
            $this->logAction('delete_recipe', 'inventory', "Menghapus bahan resep");
            return redirect()->to('/inventory')->with('success', 'Bahan resep berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->to('/inventory')->with('error', 'Gagal menghapus resep: ' . $e->getMessage());
        }
    }

    public function saveStockOpname()
    {
        $rules = [
            'item_type'  => 'required|in_list[product,raw_material]',
            'item_id'    => 'required',
            'actual_qty' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Input stok opname tidak valid.');
        }

        $type = $this->request->getVar('item_type');
        $id = $this->request->getVar('item_id');
        $actualQty = (float)$this->request->getVar('actual_qty');
        $notes = $this->request->getVar('notes') ?? 'Stok opname manual';

        try {
            if ($type === 'product') {
                $productModel = new ProductModel();
                $product = $productModel->where('tenant_id', $this->getTenantId())->find($id);
                if (!$product) throw new Exception("Produk tidak ditemukan.");
                
                $oldQty = (float)$product['current_stock'];
                $productModel->update($id, ['current_stock' => $actualQty]);
                $this->logAction('stock_opname_product', 'inventory', "Opname Produk: {$product['name']} (Sistem: {$oldQty} -> Fisik: {$actualQty}). Ket: {$notes}");
            } else {
                $rawMaterialModel = new RawMaterialModel();
                $raw = $rawMaterialModel->where('tenant_id', $this->getTenantId())->find($id);
                if (!$raw) throw new Exception("Bahan baku tidak ditemukan.");
                
                $oldQty = (float)$raw['current_stock'];
                $rawMaterialModel->update($id, ['current_stock' => $actualQty]);
                $this->logAction('stock_opname_raw_material', 'inventory', "Opname Bahan: {$raw['name']} (Sistem: {$oldQty} -> Fisik: {$actualQty}). Ket: {$notes}");
            }

            return redirect()->to('/inventory')->with('success', 'Stok opname berhasil disimpan dan dicatat di Log Audit.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Stok opname gagal: ' . $e->getMessage());
        }
    }

    public function saveUnit()
    {
        $rules = [
            'name'         => 'required',
            'abbreviation' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Input satuan tidak valid.');
        }

        $unitModel = new UnitModel();
        $data = [
            'id'           => 'unit-' . uniqid(),
            'tenant_id'    => $this->getTenantId(),
            'name'         => $this->request->getVar('name'),
            'abbreviation' => $this->request->getVar('abbreviation')
        ];

        try {
            $unitModel->insert($data);
            $this->logAction('create_unit', 'inventory', "Membuat satuan: " . $data['name']);
            return redirect()->to('/inventory')->with('success', 'Satuan baru berhasil ditambahkan.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan satuan: ' . $e->getMessage());
        }
    }
}
