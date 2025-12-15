<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <div>
                    <h1 class="h2">Laporan Stok Barang</h1>
                    <p class="text-muted mb-0">Monitor stok realtime dan analisis inventory</p>
                </div>
                
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-outline-success" onclick="printReport()">
                            <i class="fas fa-print me-1"></i> Print
                        </button>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card stat-card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="mb-0"><?= count($data_stok) ?></h3>
                                    <small>Total Barang</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-boxes"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="mb-0">
                                        <?= count(array_filter($data_stok, function($item) { 
                                            return $item['stok_terakhir'] > 10; 
                                        })) ?>
                                    </h3>
                                    <small>Stok Aman</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-warning text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="mb-0">
                                        <?= count(array_filter($data_stok, function($item) { 
                                            return $item['stok_terakhir'] > 0 && $item['stok_terakhir'] <= 10; 
                                        })) ?>
                                    </h3>
                                    <small>Stok Menipis</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="mb-0">
                                        <?= count(array_filter($data_stok, function($item) { 
                                            return $item['stok_terakhir'] <= 0; 
                                        })) ?>
                                    </h3>
                                    <small>Stok Habis</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock Summary Chart -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h6 class="card-title mb-0">
                                <i class="fas fa-chart-pie me-2"></i>Summary Stok
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-4">
                                    <div class="fw-bold text-success fs-4" id="totalStockValue">0</div>
                                    <small class="text-muted">Total Stok</small>
                                </div>
                                <div class="col-md-4">
                                    <div class="fw-bold text-primary fs-4" id="avgStockValue">0</div>
                                    <small class="text-muted">Rata-rata Stok</small>
                                </div>
                                <div class="col-md-4">
                                    <div class="fw-bold text-info fs-4" id="totalValue">Rp 0</div>
                                    <small class="text-muted">Nilai Inventory</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header bg-light">
                            <h6 class="card-title mb-0">
                                <i class="fas fa-filter me-2"></i>Filter
                            </h6>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <button class="btn btn-outline-success mb-2 btn-sm" onclick="showAllStock()">
                                <i class="fas fa-layer-group me-2"></i>Semua Stok
                            </button>
                            <button class="btn btn-outline-warning mb-2 btn-sm" onclick="showLowStock()">
                                <i class="fas fa-exclamation-triangle me-2"></i>Stok Menipis
                            </button>
                            <button class="btn btn-outline-danger btn-sm" onclick="showOutOfStock()">
                                <i class="fas fa-times-circle me-2"></i>Stok Habis
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter & Search Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h6 class="card-title mb-3">Pencarian & Filter</h6>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" placeholder="Cari nama barang, kategori, atau kode..." id="searchInput">
                                <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Urutkan Berdasarkan</label>
                                    <select class="form-select" id="sortSelect" onchange="sortTable()">
                                        <option value="nama_asc">Nama (A-Z)</option>
                                        <option value="nama_desc">Nama (Z-A)</option>
                                        <option value="stok_asc">Stok (Sedikit-Banyak)</option>
                                        <option value="stok_desc">Stok (Banyak-Sedikit)</option>
                                        <option value="kategori">Kategori</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Filter Kategori</label>
                                    <select class="form-select" id="categoryFilter" onchange="filterByCategory()">
                                        <option value="all">Semua Kategori</option>
                                        <option value="A">ATK (A)</option>
                                        <option value="B">Elektronik (B)</option>
                                        <option value="C">Peralatan Lab (C)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-boxes me-2"></i>Daftar Stok Barang
                        <span class="badge bg-primary ms-2" id="tableCount"><?= count($data_stok) ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="stokTable">
                            <thead class="table-dark">
                                <tr>
                                    <th width="8%" class="text-center">#</th>
                                    <th width="8%">Kode Barang</th>
                                    <th width="18%">Nama Barang</th>
                                    <th width="8%" class="text-center">Kategori</th>
                                    <th width="10%" class="text-center">Satuan</th>
                                    <th width="15%" class="text-center">Harga</th>
                                    <th width="12%" class="text-center">Stok Akhir</th>
                                    <th width="15%" class="text-center">Status & Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($data_stok as $index => $row): 
                                    $stockStatus = getStockStatus($row['stok_terakhir']);
                                    $statusClass = $stockStatus['class'];
                                    $statusText = $stockStatus['text'];
                                    $statusIcon = $stockStatus['icon'];
                                ?>
                                <tr class="stok-row" 
                                    data-id="<?= $row['idbarang'] ?>"
                                    data-nama="<?= $row['nama'] ?>"
                                    data-kategori="<?= $row['jenis'] ?>"
                                    data-stok="<?= $row['stok_terakhir'] ?>"
                                    data-harga="<?= $row['harga_dasar'] ?>"
                                    data-harga-jual="<?= $row['harga_jual'] ?>"
                                    data-satuan="<?= $row['nama_satuan'] ?>">
                                    <td width="8%" class="text-center"><?= $index + 1 ?></td>
                                    <td width="12%">
                                        <div class="d-flex align-items-center">
                                            <div class="item-badge me-2">
                                                <i class="fas fa-box"></i>
                                            </div>
                                            <div>
                                                <strong>#<?= $row['idbarang'] ?></strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="item-info">
                                            <div class="fw-semibold"><?= $row['nama'] ?></div>
                                            <?php if($row['stok_terakhir'] <= 5): ?>
                                                <small class="text-danger">
                                                    <i class="fas fa-exclamation-circle me-1"></i>Perlu restock
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td width="12%" class="text-center">
                                        <span class="badge bg-secondary"><?= $row['jenis'] ?></span>
                                    </td>
                                    <td width="10%" class="text-center">
                                        <?= $row['nama_satuan'] ?>
                                    </td>
                                    <td width="15%" class="text-center">
                                        <div class="price-info">
                                            <div class="text-success fw-bold">Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></div>
                                            <small class="text-muted">Dasar: Rp <?= number_format($row['harga_dasar'], 0, ',', '.') ?></small>
                                        </div>
                                    </td>
                                    <td width="12%" class="text-center">
                                        <div class="stock-display">
                                            <span class="fw-bold fs-5 <?= $statusClass ?>">
                                                <?= $row['stok_terakhir'] ?>
                                            </span>
                                            <div class="stock-status">
                                                <small class="<?= $statusClass ?>">
                                                    <i class="<?= $statusIcon ?> me-1"></i><?= $statusText ?>
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td width="15%" class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button class="btn btn-outline-info" 
                                                    onclick="showHistory(<?= $row['idbarang'] ?>, '<?= addslashes($row['nama']) ?>')"
                                                    data-bs-toggle="tooltip" title="Riwayat Stok">
                                                <i class="fas fa-history"></i>
                                            </button>
                                            <button class="btn btn-outline-warning"
                                                    onclick="showAnalytics(<?= $row['idbarang'] ?>)"
                                                    data-bs-toggle="tooltip" title="Analisis">
                                                <i class="fas fa-chart-bar"></i>
                                            </button>
                                            <?php if($row['stok_terakhir'] <= 5): ?>
                                                <a href="index.php?page=pengadaan&action=create" 
                                                   class="btn btn-outline-danger"
                                                   data-bs-toggle="tooltip" title="Buat Pengadaan">
                                                    <i class="fas fa-shopping-cart"></i>
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-outline-secondary" disabled
                                                        data-bs-toggle="tooltip" title="Stok Aman">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if(empty($data_stok)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                            <h5>Belum ada data stok</h5>
                                            <p class="text-muted">Data stok akan muncul setelah ada transaksi</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted small">
                            Menampilkan <span id="showingStart">1</span>-<span id="showingEnd"><?= min(10, count($data_stok)) ?></span> 
                            dari <span id="totalItems"><?= count($data_stok) ?></span> barang
                        </div>
                        <nav>
                            <ul class="pagination pagination-sm" id="pagination">
                                <!-- Pagination akan di-generate oleh JavaScript -->
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Modal History -->
<div class="modal fade" id="historyModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-history me-2"></i>
                    Kartu Stok: <span id="namaBarangTitle" class="fw-bold"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Informasi Barang</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="100"><strong>Nama</strong></td>
                                <td id="infoNamaBarang">-</td>
                            </tr>
                            <tr>
                                <td><strong>Kategori</strong></td>
                                <td id="infoKategori">-</td>
                            </tr>
                            <tr>
                                <td><strong>Stok Saat Ini</strong></td>
                                <td id="infoStokSekarang">-</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Statistik</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="100"><strong>Total Masuk</strong></td>
                                <td id="infoTotalMasuk">-</td>
                            </tr>
                            <tr>
                                <td><strong>Total Keluar</strong></td>
                                <td id="infoTotalKeluar">-</td>
                            </tr>
                            <tr>
                                <td><strong>Transaksi</strong></td>
                                <td id="infoTotalTransaksi">-</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th width="15%">Tanggal</th>
                                <th width="20%">Tipe Transaksi</th>
                                <th width="15%" class="text-end">Masuk</th>
                                <th width="15%" class="text-end">Keluar</th>
                                <th width="15%" class="text-end">Sisa Stok</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="historyBody">
                            <tr>
                                <td colspan="6" class="text-center text-muted">Loading data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
                <button type="button" class="btn btn-primary" onclick="printHistory()">
                    <i class="fas fa-print me-1"></i> Cetak Laporan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Analytics Modal -->
<div class="modal fade" id="analyticsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-chart-line me-2"></i>
                    Analisis Stok Barang
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="analyticsContent">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat analisis...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Helper function untuk status stok
function getStockStatus($stock) {
    if ($stock <= 0) {
        return [
            'class' => 'text-danger',
            'text' => 'Stok Habis',
            'icon' => 'fas fa-times-circle'
        ];
    } elseif ($stock <= 5) {
        return [
            'class' => 'text-warning',
            'text' => 'Stok Menipis',
            'icon' => 'fas fa-exclamation-triangle'
        ];
    } elseif ($stock <= 10) {
        return [
            'class' => 'text-info',
            'text' => 'Stok Sedang',
            'icon' => 'fas fa-info-circle'
        ];
    } else {
        return [
            'class' => 'text-success',
            'text' => 'Stok Aman',
            'icon' => 'fas fa-check-circle'
        ];
    }
}
?>

<style>
.stat-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: none;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.stat-icon {
    font-size: 2rem;
    opacity: 0.7;
}

.item-badge {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #6c757d, #adb5bd);
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.item-info {
    line-height: 1.4;
}

.price-info {
    line-height: 1.4;
}

.stock-display {
    line-height: 1.4;
}

.stock-status {
    margin-top: 2px;
}

.empty-state {
    padding: 2rem 1rem;
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
}

.table-hover tbody tr:hover {
    background-color: rgba(108, 117, 125, 0.04);
}

/* Stock level indicators */
.stock-low {
    background-color: rgba(255, 193, 7, 0.1) !important;
}

.stock-critical {
    background-color: rgba(220, 53, 69, 0.1) !important;
}

.stock-good {
    background-color: rgba(40, 167, 69, 0.05) !important;
}

/* Responsive */
@media (max-width: 768px) {
    .stat-card .card-body {
        padding: 1rem;
    }
    
    .stat-card h3 {
        font-size: 1.5rem;
    }
    
    .btn-group {
        flex-wrap: wrap;
    }
}
</style>

<script>
let currentBarangId = null;
let currentBarangNama = null;
let currentPage = 1;
let itemsPerPage = 10;
let allRows = [];

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Store all rows for filtering and pagination
    allRows = Array.from(document.querySelectorAll('.stok-row'));
    
    // Initialize pagination
    updatePagination();
    
    // Calculate stock summary
    calculateStockSummary();
});

function calculateStockSummary() {
    const totalStock = allRows.reduce((sum, row) => {
        return sum + parseInt(row.getAttribute('data-stok'));
    }, 0);
    
    const totalValue = allRows.reduce((sum, row) => {
        return sum + (parseInt(row.getAttribute('data-stok')) * parseFloat(row.getAttribute('data-harga')));
    }, 0);
    
    const avgStock = totalStock / allRows.length;
    
    document.getElementById('totalStockValue').textContent = totalStock;
    document.getElementById('avgStockValue').textContent = Math.round(avgStock);
    document.getElementById('totalValue').textContent = 'Rp ' + numberFormat(totalValue);
}

function showHistory(id, nama) {
    currentBarangId = id;
    currentBarangNama = nama;
    
    // Update modal title
    document.getElementById('namaBarangTitle').innerText = nama;
    
    const tbody = document.getElementById('historyBody');
    
    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Loading data...</td></tr>';
    
    // Reset info fields
    resetInfoFields();
    
    const historyModal = new bootstrap.Modal(document.getElementById('historyModal'));
    historyModal.show();

    // Ambil data history dari API
    fetch(`index.php?page=laporan_stok&action=history_json&id=${id}`)
    .then(res => {
        if (!res.ok) {
            throw new Error('Network response was not ok');
        }
        return res.json();
    })
    .then(data => {
        console.log('History data received:', data);
        
        tbody.innerHTML = '';
        
        if(data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        Belum ada riwayat transaksi
                    </td>
                </tr>
            `;
            return;
        }

        let totalMasuk = 0;
        let totalKeluar = 0;
        
        data.forEach((row, index) => {
            const isMasuk = row.jenis_transaksi === 'M';
            if (isMasuk) {
                totalMasuk += parseInt(row.masuk || 0);
            } else {
                totalKeluar += parseInt(row.keluar || 0);
            }
            
            const badgeClass = isMasuk ? 'bg-success' : 'bg-warning text-dark';
            const badgeText = isMasuk ? 'MASUK' : 'KELUAR';
            const masukDisplay = isMasuk ? `<span class="fw-bold text-success">+${row.masuk}</span>` : '-';
            const keluarDisplay = !isMasuk ? `<span class="fw-bold text-danger">-${row.keluar}</span>` : '-';
            
            // Format tanggal
            const dateObj = new Date(row.created_at);
            const formattedDate = dateObj.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            
            tbody.innerHTML += `
                <tr>
                    <td><small>${formattedDate}</small></td>
                    <td><span class="badge ${badgeClass}">${badgeText}</span></td>
                    <td class="text-end">${masukDisplay}</td>
                    <td class="text-end">${keluarDisplay}</td>
                    <td class="text-end fw-bold bg-light">${row.stock}</td>
                    <td><small class="text-muted">${row.keterangan || '-'}</small></td>
                </tr>
            `;
        });
        
        // Update additional info
        updateHistoryInfo(id, data, totalMasuk, totalKeluar);
        
    })
    .catch(error => {
        console.error('Error fetching history:', error);
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-danger py-4">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Terjadi kesalahan saat memuat data
                </td>
            </tr>
        `;
    });
}

function resetInfoFields() {
    document.getElementById('infoNamaBarang').textContent = '-';
    document.getElementById('infoKategori').textContent = '-';
    document.getElementById('infoStokSekarang').textContent = '-';
    document.getElementById('infoTotalMasuk').textContent = '-';
    document.getElementById('infoTotalKeluar').textContent = '-';
    document.getElementById('infoTotalTransaksi').textContent = '-';
}

function updateHistoryInfo(id, data, totalMasuk, totalKeluar) {
    // Cari row yang sesuai berdasarkan data attribute
    const foundRow = document.querySelector(`tr[data-id="${id}"]`);
    
    if (foundRow) {
        const nama = foundRow.getAttribute('data-nama');
        const kategori = foundRow.getAttribute('data-kategori');
        const stok = foundRow.getAttribute('data-stok');
        
        document.getElementById('infoNamaBarang').textContent = nama;
        document.getElementById('infoKategori').textContent = kategori;
        document.getElementById('infoStokSekarang').textContent = stok;
        document.getElementById('infoTotalMasuk').textContent = totalMasuk;
        document.getElementById('infoTotalKeluar').textContent = totalKeluar;
        document.getElementById('infoTotalTransaksi').textContent = data.length + ' transaksi';
    }
}

function showAnalytics(id) {
    const analyticsModal = new bootstrap.Modal(document.getElementById('analyticsModal'));
    const content = document.getElementById('analyticsContent');
    
    // Find the row data
    const foundRow = document.querySelector(`tr[data-id="${id}"]`);
    
    if (foundRow) {
        const nama = foundRow.getAttribute('data-nama');
        const stok = foundRow.getAttribute('data-stok');
        const harga = foundRow.getAttribute('data-harga');
        const hargaJual = foundRow.getAttribute('data-harga-jual');
        const kategori = foundRow.getAttribute('data-kategori');
        const satuan = foundRow.getAttribute('data-satuan');
        
        const margin = ((parseFloat(hargaJual) - parseFloat(harga)) / parseFloat(harga)) * 100;
        
        content.innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <h6>Informasi Barang</h6>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td width="120"><strong>Nama</strong></td>
                            <td>${nama}</td>
                        </tr>
                        <tr>
                            <td><strong>Kategori</strong></td>
                            <td>${kategori}</td>
                        </tr>
                        <tr>
                            <td><strong>Satuan</strong></td>
                            <td>${satuan}</td>
                        </tr>
                        <tr>
                            <td><strong>Stok Saat Ini</strong></td>
                            <td class="fw-bold">${stok}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6>Analisis Harga</h6>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td width="120"><strong>Harga Dasar</strong></td>
                            <td>Rp ${numberFormat(harga)}</td>
                        </tr>
                        <tr>
                            <td><strong>Harga Jual</strong></td>
                            <td class="text-success fw-bold">Rp ${numberFormat(hargaJual)}</td>
                        </tr>
                        <tr>
                            <td><strong>Margin</strong></td>
                            <td class="fw-bold text-success">${margin.toFixed(1)}%</td>
                        </tr>
                        <tr>
                            <td><strong>Nilai Stok</strong></td>
                            <td class="fw-bold">Rp ${numberFormat(parseFloat(stok) * parseFloat(hargaJual))}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <div class="alert alert-info mt-3">
                <i class="fas fa-lightbulb me-2"></i>
                <strong>Tips:</strong> 
                ${stok <= 5 ? 
                    'Stok menipis! Pertimbangkan untuk melakukan pengadaan.' : 
                    'Stok dalam kondisi baik. Pantau secara berkala.'
                }
            </div>
        `;
    }
    
    analyticsModal.show();
}

function showAllStock() {
    const rows = document.querySelectorAll('.stok-row');
    rows.forEach(row => row.style.display = '');
    updatePagination();
    showAlert('Menampilkan semua stok', 'info');
}

function showLowStock() {
    const rows = document.querySelectorAll('.stok-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const stok = parseInt(row.getAttribute('data-stok'));
        if (stok > 0 && stok <= 10) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    updatePagination();
    showAlert(`Menampilkan ${visibleCount} barang dengan stok menipis`, 'warning');
}

function showOutOfStock() {
    const rows = document.querySelectorAll('.stok-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const stok = parseInt(row.getAttribute('data-stok'));
        if (stok <= 0) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    updatePagination();
    showAlert(`Menampilkan ${visibleCount} barang dengan stok habis`, 'danger');
}

function exportToExcel() {
    const table = document.getElementById('stokTable');
    const html = table.outerHTML;
    const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `laporan-stok-${new Date().toISOString().split('T')[0]}.xls`;
    a.click();
    URL.revokeObjectURL(url);
}

function printReport() {
    window.print();
}

function printHistory() {
    // Simple print functionality for history
    const printWindow = window.open('', '_blank', 'width=800,height=600');
    printWindow.document.write(`
        <html>
            <head>
                <title>Kartu Stok - ${currentBarangNama}</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
                    table { width: 100%; border-collapse: collapse; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background-color: #f2f2f2; }
                    @media print {
                        body { margin: 0; }
                    }
                </style>
            </head>
            <body>
                <div class="header">
                    <h1>KARTU STOK</h1>
                    <h2>${currentBarangNama}</h2>
                    <p>Dicetak pada: ${new Date().toLocaleString('id-ID')}</p>
                </div>
                <div id="printContent">Loading...</div>
                <script>
                    // Copy table content for print
                    setTimeout(() => {
                        const originalTable = document.getElementById('historyBody');
                        const printContent = document.getElementById('printContent');
                        if (originalTable) {
                            printContent.innerHTML = '<table>' + originalTable.parentElement.innerHTML + '</table>';
                            window.print();
                        }
                    }, 500);
                <\/script>
            </body>
        </html>
    `);
    printWindow.document.close();
}

// Search functionality
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('.stok-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    document.getElementById('tableCount').textContent = visibleCount;
    updatePagination();
});

function clearSearch() {
    document.getElementById('searchInput').value = '';
    const rows = document.querySelectorAll('.stok-row');
    rows.forEach(row => row.style.display = '');
    document.getElementById('tableCount').textContent = rows.length;
    updatePagination();
}

function sortTable() {
    const sortBy = document.getElementById('sortSelect').value;
    const tbody = document.querySelector('#stokTable tbody');
    const rows = Array.from(tbody.querySelectorAll('.stok-row'));
    
    rows.sort((a, b) => {
        const namaA = a.getAttribute('data-nama').toLowerCase();
        const namaB = b.getAttribute('data-nama').toLowerCase();
        const stokA = parseInt(a.getAttribute('data-stok'));
        const stokB = parseInt(b.getAttribute('data-stok'));
        const kategoriA = a.getAttribute('data-kategori');
        const kategoriB = b.getAttribute('data-kategori');
        
        switch(sortBy) {
            case 'nama_asc':
                return namaA.localeCompare(namaB);
            case 'nama_desc':
                return namaB.localeCompare(namaA);
            case 'stok_asc':
                return stokA - stokB;
            case 'stok_desc':
                return stokB - stokA;
            case 'kategori':
                return kategoriA.localeCompare(kategoriB);
            default:
                return 0;
        }
    });
    
    // Clear and re-append sorted rows
    rows.forEach(row => tbody.appendChild(row));
    updatePagination();
}

function filterByCategory() {
    const category = document.getElementById('categoryFilter').value;
    const rows = document.querySelectorAll('.stok-row');
    
    rows.forEach(row => {
        const rowCategory = row.getAttribute('data-kategori');
        if (category === 'all' || rowCategory === category) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    
    updatePagination();
}

function updatePagination() {
    itemsPerPage = parseInt(document.getElementById('itemsPerPage')?.value || 10);
    const visibleRows = Array.from(document.querySelectorAll('.stok-row'))
        .filter(row => row.style.display !== 'none');
    
    const totalPages = Math.ceil(visibleRows.length / itemsPerPage);
    
    // Show/hide rows based on current page
    visibleRows.forEach((row, index) => {
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        
        if (index >= startIndex && index < endIndex) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    
    // Update showing info
    const start = (currentPage - 1) * itemsPerPage + 1;
    const end = Math.min(currentPage * itemsPerPage, visibleRows.length);
    document.getElementById('showingStart').textContent = start;
    document.getElementById('showingEnd').textContent = end;
    document.getElementById('totalItems').textContent = visibleRows.length;
    
    // Generate pagination buttons
    generatePagination(totalPages);
}

function generatePagination(totalPages) {
    const pagination = document.getElementById('pagination');
    if (!pagination) return;
    
    pagination.innerHTML = '';
    
    // Previous button
    const prevLi = document.createElement('li');
    prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
    prevLi.innerHTML = `<a class="page-link" href="#" onclick="changePage(${currentPage - 1})">Previous</a>`;
    pagination.appendChild(prevLi);
    
    // Page buttons
    for (let i = 1; i <= totalPages; i++) {
        const li = document.createElement('li');
        li.className = `page-item ${currentPage === i ? 'active' : ''}`;
        li.innerHTML = `<a class="page-link" href="#" onclick="changePage(${i})">${i}</a>`;
        pagination.appendChild(li);
    }
    
    // Next button
    const nextLi = document.createElement('li');
    nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
    nextLi.innerHTML = `<a class="page-link" href="#" onclick="changePage(${currentPage + 1})">Next</a>`;
    pagination.appendChild(nextLi);
}

function changePage(page) {
    currentPage = page;
    updatePagination();
}

function showAlert(message, type) {
    // Create toast notification
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-bg-${type} border-0`;
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-${getIcon(type)} me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    const container = document.createElement('div');
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    container.appendChild(toast);
    
    document.body.appendChild(container);
    
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    // Remove after hide
    toast.addEventListener('hidden.bs.toast', function() {
        container.remove();
    });
}

function getIcon(type) {
    const icons = {
        'success': 'check-circle',
        'warning': 'exclamation-triangle',
        'info': 'info-circle',
        'danger': 'times-circle'
    };
    return icons[type] || 'info-circle';
}

function numberFormat(number) {
    return new Intl.NumberFormat('id-ID').format(number);
}
</script>

<?php require_once 'views/layouts/footer.php'; ?>