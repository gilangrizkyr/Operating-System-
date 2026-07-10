<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold"><?= esc($title) ?></h1>
            <p class="text-secondary mb-0">Kelola stok barang jadi, bahan baku resep (BOM), penyesuaian stok opname, dan satuan ukur.</p>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 10px;">
            <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 10px;">
            <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Main Navigation Tabs -->
    <div class="card shadow-sm border-0" style="border-radius: 16px; overflow: hidden;">
        <div class="card-header bg-white border-bottom p-0">
            <ul class="nav nav-tabs nav-fill border-0" id="inventoryTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active py-3 fw-bold" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab" aria-controls="products" aria-selected="true">
                        <i class="fas fa-boxes me-2"></i> Produk Barang Jadi
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 fw-bold" id="raw-materials-tab" data-bs-toggle="tab" data-bs-target="#raw-materials" type="button" role="tab" aria-controls="raw-materials" aria-selected="false">
                        <i class="fas fa-pepper-hot me-2"></i> Bahan Baku
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 fw-bold" id="recipes-tab" data-bs-toggle="tab" data-bs-target="#recipes" type="button" role="tab" aria-controls="recipes" aria-selected="false">
                        <i class="fas fa-mortar-pestle me-2"></i> Resep & BOM
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 fw-bold" id="stock-opname-tab" data-bs-toggle="tab" data-bs-target="#stock-opname" type="button" role="tab" aria-controls="stock-opname" aria-selected="false">
                        <i class="fas fa-clipboard-check me-2"></i> Stok Opname
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 fw-bold" id="units-tab" data-bs-toggle="tab" data-bs-target="#units" type="button" role="tab" aria-controls="units" aria-selected="false">
                        <i class="fas fa-ruler me-2"></i> Satuan Ukur
                    </button>
                </li>
            </ul>
        </div>
        
        <div class="card-body p-4">
            <div class="tab-content" id="inventoryTabContent">
                
                <!-- TAB 1: PRODUCTS -->
                <div class="tab-pane fade show active" id="products" role="tabpanel" aria-labelledby="products-tab">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">Daftar Produk Barang Jadi</h5>
                        <button class="btn btn-primary" onclick="openAddProductModal()">
                            <i class="fas fa-plus me-1"></i> Tambah Produk
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>SKU</th>
                                    <th>Barcode</th>
                                    <th>Kategori</th>
                                    <th>Harga Jual</th>
                                    <th>Metode Stok</th>
                                    <th>Stok Saat Ini</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($products)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-secondary">Belum ada produk terdaftar.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($products as $prod): ?>
                                        <tr>
                                            <td class="fw-bold text-dark"><?= esc($prod['name']) ?></td>
                                            <td><span class="font-monospace text-secondary"><?= esc($prod['sku'] ?: '-') ?></span></td>
                                            <td><?= esc($prod['barcode'] ?: '-') ?></td>
                                            <td><span class="badge bg-light text-dark"><?= esc($prod['category'] ?: 'General') ?></span></td>
                                            <td class="font-monospace fw-bold text-primary">Rp <?= number_format($prod['price'], 0, ',', '.') ?></td>
                                            <td>
                                                <?php if ($prod['is_track_stock']): ?>
                                                    <span class="badge bg-info text-white">Stok Langsung</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary text-white">Resep (BOM)</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="font-monospace">
                                                <?php if ($prod['is_track_stock']): ?>
                                                    <?= esc($prod['current_stock']) ?>
                                                <?php else: ?>
                                                    <span class="text-muted italic">Dihitung dari Bahan</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <button class="btn btn-outline-secondary btn-sm me-1 btn-edit-product" 
                                                        data-id="<?= esc($prod['id']) ?>"
                                                        data-name="<?= esc($prod['name']) ?>"
                                                        data-sku="<?= esc($prod['sku']) ?>"
                                                        data-barcode="<?= esc($prod['barcode']) ?>"
                                                        data-category="<?= esc($prod['category']) ?>"
                                                        data-price="<?= esc($prod['price']) ?>"
                                                        data-istrack="<?= esc($prod['is_track_stock']) ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="/inventory/product/delete/<?= esc($prod['id']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 2: RAW MATERIALS -->
                <div class="tab-pane fade" id="raw-materials" role="tabpanel" aria-labelledby="raw-materials-tab">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">Daftar Bahan Baku & Inventori Resep</h5>
                        <button class="btn btn-primary" onclick="openAddRawModal()">
                            <i class="fas fa-plus me-1"></i> Tambah Bahan Baku
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Bahan</th>
                                    <th>SKU</th>
                                    <th>Stok Saat Ini</th>
                                    <th>Batas Minimum</th>
                                    <th>Satuan</th>
                                    <th>HPP Rata-rata</th>
                                    <th>Status Stok</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($rawMaterials)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-secondary">Belum ada bahan baku terdaftar.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($rawMaterials as $raw): ?>
                                        <?php 
                                        $isLow = $raw['current_stock'] < $raw['min_stock'];
                                        ?>
                                        <tr>
                                            <td class="fw-bold text-dark"><?= esc($raw['name']) ?></td>
                                            <td><span class="font-monospace text-secondary"><?= esc($raw['sku'] ?: '-') ?></span></td>
                                            <td class="font-monospace fw-bold <?= $isLow ? 'text-danger' : 'text-success' ?>"><?= esc($raw['current_stock']) ?></td>
                                            <td class="font-monospace"><?= esc($raw['min_stock']) ?></td>
                                            <td><span class="badge bg-light text-secondary"><?= esc($raw['unit_abbr'] ?: 'pcs') ?></span></td>
                                            <td class="font-monospace">Rp <?= number_format($raw['average_cost'], 0, ',', '.') ?></td>
                                            <td>
                                                <?php if ($isLow): ?>
                                                    <span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i> Stok Menipis</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Aman</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <button class="btn btn-outline-secondary btn-sm me-1 btn-edit-raw"
                                                        data-id="<?= esc($raw['id']) ?>"
                                                        data-name="<?= esc($raw['name']) ?>"
                                                        data-sku="<?= esc($raw['sku']) ?>"
                                                        data-unit="<?= esc($raw['unit_id']) ?>"
                                                        data-min="<?= esc($raw['min_stock']) ?>"
                                                        data-cost="<?= esc($raw['average_cost']) ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="/inventory/raw/delete/<?= esc($raw['id']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus bahan baku ini?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: RECIPES & BOM -->
                <div class="tab-pane fade" id="recipes" role="tabpanel" aria-labelledby="recipes-tab">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">Komposisi & Resep Produk (BOM)</h5>
                        <button class="btn btn-primary" onclick="openAddRecipeModal()">
                            <i class="fas fa-plus me-1"></i> Tambah Komposisi
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk Jadi</th>
                                    <th>Bahan Baku Komposisi</th>
                                    <th>Kebutuhan Takaran</th>
                                    <th>Satuan</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recipes)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-secondary">Belum ada komposisi resep yang dikonfigurasi.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recipes as $rec): ?>
                                        <tr>
                                            <td class="fw-bold text-dark"><?= esc($rec['product_name']) ?></td>
                                            <td><?= esc($rec['raw_material_name']) ?></td>
                                            <td class="font-monospace fw-bold"><?= esc($rec['quantity_required']) ?></td>
                                            <td><span class="badge bg-light text-secondary"><?= esc($rec['unit_abbr'] ?: 'pcs') ?></span></td>
                                            <td class="text-end">
                                                <button class="btn btn-outline-secondary btn-sm me-1 btn-edit-recipe"
                                                        data-id="<?= esc($rec['id']) ?>"
                                                        data-prod="<?= esc($rec['product_id']) ?>"
                                                        data-raw="<?= esc($rec['raw_material_id']) ?>"
                                                        data-qty="<?= esc($rec['quantity_required']) ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="/inventory/recipe/delete/<?= esc($rec['id']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus komposisi bahan resep ini?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 4: STOCK OPNAME -->
                <div class="tab-pane fade" id="stock-opname" role="tabpanel" aria-labelledby="stock-opname-tab">
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="card border shadow-sm" style="border-radius: 12px;">
                                <div class="card-body p-4">
                                    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-clipboard-check text-warning me-2"></i> Form Stok Opname (Penyesuaian Fisik)</h5>
                                    <p class="text-secondary small mb-4">Gunakan form ini untuk menyinkronkan jumlah stok aktual di lapangan dengan sistem. Seluruh penyesuaian akan dicatat di Log Audit.</p>
                                    
                                    <form action="/inventory/opname/save" method="POST">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Tipe Inventori</label>
                                            <div class="d-flex gap-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="item_type" id="opnameTypeProd" value="product" checked>
                                                    <label class="form-check-label" for="opnameTypeProd">Produk Barang Jadi</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="item_type" id="opnameTypeRaw" value="raw_material">
                                                    <label class="form-check-label" for="opnameTypeRaw">Bahan Baku</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Select Item Group -->
                                        <div class="mb-3" id="groupSelectProduct">
                                            <label for="opnameProductId" class="form-label fw-semibold">Pilih Produk</label>
                                            <select class="form-select" name="item_id" id="opnameProductId">
                                                <?php foreach ($products as $p): ?>
                                                    <?php if ($p['is_track_stock']): ?>
                                                        <option value="<?= esc($p['id']) ?>">
                                                            <?= esc($p['name']) ?> (Stok Sistem: <?= esc($p['current_stock']) ?>)
                                                        </option>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="mb-3" id="groupSelectRaw" style="display: none;">
                                            <label for="opnameRawId" class="form-label fw-semibold">Pilih Bahan Baku</label>
                                            <select class="form-select" name="item_id" id="opnameRawId" disabled>
                                                <?php foreach ($rawMaterials as $r): ?>
                                                    <option value="<?= esc($r['id']) ?>">
                                                        <?= esc($r['name']) ?> (Stok Sistem: <?= esc($r['current_stock']) ?> <?= esc($r['unit_abbr']) ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="actualQty" class="form-label fw-semibold">Jumlah Fisik Aktual</label>
                                            <input type="number" step="0.01" class="form-control" name="actual_qty" id="actualQty" placeholder="Masukkan jumlah yang dihitung fisik" required>
                                        </div>

                                        <div class="mb-4">
                                            <label for="opnameNotes" class="form-label fw-semibold">Keterangan / Alasan Selisih</label>
                                            <textarea class="form-control" name="notes" id="opnameNotes" rows="3" placeholder="Contoh: Stok bocor, rusak, atau salah hitung awal..."></textarea>
                                        </div>

                                        <button type="submit" class="btn btn-warning w-100 py-3 fw-bold text-dark rounded-3">
                                            <i class="fas fa-save me-1"></i> Simpan Penyesuaian Stok
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 5: UNITS -->
                <div class="tab-pane fade" id="units" role="tabpanel" aria-labelledby="units-tab">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">Satuan Pengukuran (UOM)</h5>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUnit">
                            <i class="fas fa-plus me-1"></i> Tambah Satuan
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-7">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Singkatan</th>
                                            <th>Nama Lengkap Satuan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($units)): ?>
                                            <tr>
                                                <td colspan="2" class="text-center py-4 text-secondary">Belum ada satuan ditambahkan.</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($units as $u): ?>
                                                <tr>
                                                    <td><span class="badge bg-secondary font-monospace"><?= esc($u['abbreviation']) ?></span></td>
                                                    <td class="fw-bold text-dark"><?= esc($u['name']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="bg-light p-4 rounded-3 border">
                                <h6 class="fw-bold text-dark mb-2"><i class="fas fa-info-circle text-info me-1"></i> Informasi Satuan Baku</h6>
                                <p class="text-secondary small mb-0">Satuan ukur digunakan untuk memudahkan pembagian resep bahan baku seperti ml (mililiter) untuk susu, gr (gram) untuk bubuk kopi, atau pcs (pieces) untuk sedotan dan gelas.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- MODAL 1: PRODUCT FORM -->
<div class="modal fade" id="modalProduct" tabindex="-1" aria-labelledby="modalProductLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalProductLabel">Form Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/inventory/product/save" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="prodId">
                    
                    <div class="mb-3">
                        <label for="prodName" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" name="name" id="prodName" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="prodSku" class="form-label">SKU</label>
                            <input type="text" class="form-control font-monospace" name="sku" id="prodSku">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prodBarcode" class="form-label">Barcode</label>
                            <input type="text" class="form-control" name="barcode" id="prodBarcode">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="prodCategory" class="form-label">Kategori</label>
                            <input type="text" class="form-control" name="category" id="prodCategory" placeholder="Contoh: Kopi, Makanan">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prodPrice" class="form-label">Harga Jual (Rp)</label>
                            <input type="number" class="form-control" name="price" id="prodPrice" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_track_stock" id="prodIsTrack" value="1">
                            <label class="form-check-label fw-semibold" for="prodIsTrack">Pantau Stok Produk Langsung</label>
                        </div>
                        <small class="text-muted d-block mt-1">Nyalakan jika produk langsung memiliki kuantitas stok barang jadi. Matikan jika stok produk ini dipotong secara dinamis melalui bahan baku (BOM) di tab Resep.</small>
                    </div>

                    <div class="mb-3" id="groupInitialStock">
                        <label for="prodInitialStock" class="form-label">Stok Awal</label>
                        <input type="number" step="0.01" class="form-control" name="current_stock" id="prodInitialStock" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL 2: RAW MATERIAL FORM -->
<div class="modal fade" id="modalRaw" tabindex="-1" aria-labelledby="modalRawLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalRawLabel">Form Bahan Baku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/inventory/raw/save" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="rawId">
                    
                    <div class="mb-3">
                        <label for="rawName" class="form-label">Nama Bahan Baku</label>
                        <input type="text" class="form-control" name="name" id="rawName" required placeholder="Contoh: Espresso Beans Toraja">
                    </div>

                    <div class="mb-3">
                        <label for="rawSku" class="form-label">SKU</label>
                        <input type="text" class="form-control font-monospace" name="sku" id="rawSku">
                    </div>

                    <div class="mb-3">
                        <label for="rawUnit" class="form-label">Satuan Ukur (UOM)</label>
                        <select class="form-select" name="unit_id" id="rawUnit" required>
                            <?php foreach ($units as $u): ?>
                                <option value="<?= esc($u['id']) ?>"><?= esc($u['name']) ?> (<?= esc($u['abbreviation']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="rawMinStock" class="form-label">Batas Minimum Stok</label>
                            <input type="number" step="0.01" class="form-control" name="min_stock" id="rawMinStock" required value="10">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="rawCost" class="form-label">HPP Satuan (Rata-rata)</label>
                            <input type="number" class="form-control" name="average_cost" id="rawCost" required value="0">
                        </div>
                    </div>

                    <div class="mb-3" id="groupRawInitialStock">
                        <label for="rawInitialStock" class="form-label">Stok Awal</label>
                        <input type="number" step="0.01" class="form-control" name="current_stock" id="rawInitialStock" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL 3: RECIPE FORM -->
<div class="modal fade" id="modalRecipe" tabindex="-1" aria-labelledby="modalRecipeLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalRecipeLabel">Form Komposisi Resep</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/inventory/recipe/save" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="recId">
                    
                    <div class="mb-3">
                        <label for="recProduct" class="form-label">Pilih Produk Jadi</label>
                        <select class="form-select" name="product_id" id="recProduct" required>
                            <?php foreach ($products as $p): ?>
                                <?php if (!$p['is_track_stock']): ?>
                                    <option value="<?= esc($p['id']) ?>"><?= esc($p['name']) ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="recRaw" class="form-label">Pilih Bahan Baku Komposisi</label>
                        <select class="form-select" name="raw_material_id" id="recRaw" required>
                            <?php foreach ($rawMaterials as $r): ?>
                                <option value="<?= esc($r['id']) ?>"><?= esc($r['name']) ?> (<?= esc($r['unit_abbr']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="recQty" class="form-label">Jumlah Takaran Kebutuhan</label>
                        <input type="number" step="0.001" class="form-control" name="quantity_required" id="recQty" required placeholder="Contoh: 0.15">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL 4: UNIT FORM -->
<div class="modal fade" id="modalUnit" tabindex="-1" aria-labelledby="modalUnitLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalUnitLabel">Tambah Satuan Ukur Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/inventory/unit/save" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="unitAbbr" class="form-label">Singkatan Satuan</label>
                        <input type="text" class="form-control" name="abbreviation" id="unitAbbr" required placeholder="Contoh: gr, ml, pcs, kg">
                    </div>
                    <div class="mb-3">
                        <label for="unitName" class="form-label">Nama Lengkap Satuan</label>
                        <input type="text" class="form-control" name="name" id="unitName" required placeholder="Contoh: Gram, Mililiter, Pieces, Kilogram">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- CLIENT SCRIPT TO HANDLE MODAL EDITS -->
<script>
    function openAddProductModal() {
        $('#prodId').val('');
        $('#prodName').val('');
        $('#prodSku').val('');
        $('#prodBarcode').val('');
        $('#prodCategory').val('');
        $('#prodPrice').val('');
        $('#prodIsTrack').prop('checked', true);
        $('#groupInitialStock').show();
        $('#modalProductLabel').text('Tambah Produk Baru');
        $('#modalProduct').modal('show');
    }

    function openAddRawModal() {
        $('#rawId').val('');
        $('#rawName').val('');
        $('#rawSku').val('');
        $('#rawMinStock').val('10');
        $('#rawCost').val('0');
        $('#groupRawInitialStock').show();
        $('#modalRawLabel').text('Tambah Bahan Baku Baru');
        $('#modalRaw').modal('show');
    }

    function openAddRecipeModal() {
        $('#recId').val('');
        $('#recQty').val('');
        $('#modalRecipeLabel').text('Tambah Komposisi Bahan Resep');
        $('#modalRecipe').modal('show');
    }

    $(document).ready(function() {
        // Edit Product Click
        $('.btn-edit-product').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const sku = $(this).data('sku');
            const barcode = $(this).data('barcode');
            const category = $(this).data('category');
            const price = $(this).data('price');
            const istrack = $(this).data('istrack');

            $('#prodId').val(id);
            $('#prodName').val(name);
            $('#prodSku').val(sku);
            $('#prodBarcode').val(barcode);
            $('#prodCategory').val(category);
            $('#prodPrice').val(price);
            $('#prodIsTrack').prop('checked', istrack == 1);
            $('#groupInitialStock').hide(); // hide initial stock on edit
            
            $('#modalProductLabel').text('Edit Produk');
            $('#modalProduct').modal('show');
        });

        // Edit Raw Material Click
        $('.btn-edit-raw').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const sku = $(this).data('sku');
            const unit = $(this).data('unit');
            const min = $(this).data('min');
            const cost = $(this).data('cost');

            $('#rawId').val(id);
            $('#rawName').val(name);
            $('#rawSku').val(sku);
            $('#rawUnit').val(unit);
            $('#rawMinStock').val(min);
            $('#rawCost').val(cost);
            $('#groupRawInitialStock').hide(); // hide initial stock on edit

            $('#modalRawLabel').text('Edit Bahan Baku');
            $('#modalRaw').modal('show');
        });

        // Edit Recipe/BOM Click
        $('.btn-edit-recipe').on('click', function() {
            const id = $(this).data('id');
            const prod = $(this).data('prod');
            const raw = $(this).data('raw');
            const qty = $(this).data('qty');

            $('#recId').val(id);
            $('#recProduct').val(prod);
            $('#recRaw').val(raw);
            $('#recQty').val(qty);

            $('#modalRecipeLabel').text('Edit Komposisi Resep');
            $('#modalRecipe').modal('show');
        });

        // Toggle Stock Opname Fields based on Item Type Selected
        $('input[name="item_type"]').on('change', function() {
            const val = $(this).val();
            if (val === 'product') {
                $('#groupSelectProduct').show();
                $('#opnameProductId').prop('disabled', false);
                $('#groupSelectRaw').hide();
                $('#opnameRawId').prop('disabled', true);
            } else {
                $('#groupSelectProduct').hide();
                $('#opnameProductId').prop('disabled', true);
                $('#groupSelectRaw').show();
                $('#opnameRawId').prop('disabled', false);
            }
        });
    });
</script>

<?= $this->endSection() ?>
