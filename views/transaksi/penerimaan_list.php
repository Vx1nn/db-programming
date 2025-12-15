<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <div>
                    <h1 class="h2">Data Penerimaan Barang</h1>
                    <p class="text-muted mb-0">Monitor dan kelola penerimaan barang dari pengadaan</p>
                </div>
                
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="index.php?page=penerimaan&action=create" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-1"></i> Terima Barang Baru
                        </a>
                    </div>
                </div>
            </div>

            <?php if(isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-<?= $_SESSION['flash_type'] ?> alert-dismissible fade show">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-<?= $_SESSION['flash_type'] == 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                        <div>
                            <?= $_SESSION['flash_message'] ?>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['flash_message']); unset($_SESSION['flash_type']); ?>
            <?php endif; ?>

            <!-- Quick Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card stat-card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="mb-0"><?= count($data_penerimaan) ?></h3>
                                    <small>Total Penerimaan</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-check-circle"></i>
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
                                        <?= 
                                            array_sum(array_map(function($item) {
                                                // Hitung total items dari semua penerimaan
                                                // Ini bisa dioptimalkan dengan query yang lebih baik
                                                return 1; // Placeholder, bisa diganti dengan count items
                                            }, $data_penerimaan)) 
                                        ?>
                                    </h3>
                                    <small>Item Diterima</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-boxes"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="mb-0">
                                        <?= count(array_unique(array_column($data_penerimaan, 'idpengadaan'))) ?>
                                    </h3>
                                    <small>PO Diproses</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-file-invoice"></i>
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
                                        <?= count(array_unique(array_column($data_penerimaan, 'username'))) ?>
                                    </h3>
                                    <small>Petugas Aktif</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter & Search Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h6 class="card-title mb-3">Filter & Pencarian</h6>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" placeholder="Cari no. penerimaan, vendor, atau petugas..." id="searchInput">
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
                                        <option value="newest">Terbaru</option>
                                        <option value="oldest">Terlama</option>
                                        <option value="id_asc">No. Penerimaan (A-Z)</option>
                                        <option value="id_desc">No. Penerimaan (Z-A)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Items per Halaman</label>
                                    <select class="form-select" id="itemsPerPage" onchange="updatePagination()">
                                        <option value="10">10 Items</option>
                                        <option value="25">25 Items</option>
                                        <option value="50">50 Items</option>
                                        <option value="100">100 Items</option>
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
                        <i class="fas fa-list me-2"></i>Daftar Penerimaan Barang
                        <span class="badge bg-primary ms-2" id="tableCount"><?= count($data_penerimaan) ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="penerimaanTable">
                            <thead class="table-dark">
                                <tr>
                                    <th width="10%" class="text-center">No</th>
                                    <th width="15%">No. Penerimaan</th>
                                    <th width="15%">Tanggal</th>
                                    <th>Sumber Pengadaan</th>
                                    <th width="15%">Petugas</th>
                                    <th width="10%" class="text-center">Status</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($data_penerimaan as $index => $row): ?>
                                <tr class="penerimaan-row" 
                                    data-id="<?= $row['idpenerimaan'] ?>"
                                    data-pengadaan="<?= $row['idpengadaan'] ?>"
                                    data-tanggal="<?= date('Y-m-d', strtotime($row['created_at'])) ?>"
                                    data-petugas="<?= $row['username'] ?>">
                                    <td width="10%" class="text-center"><?= $index + 1 ?></td>
                                    <td width="15%">
                                        <div class="d-flex align-items-center">
                                            <div class="receive-badge me-2">
                                                <i class="fas fa-check"></i>
                                            </div>
                                            <div>
                                                <strong>RCV-<?= str_pad($row['idpenerimaan'], 4, '0', STR_PAD_LEFT) ?></strong>
                                                <br>
                                                <small class="text-muted">Ref: PO-<?= str_pad($row['idpengadaan'], 4, '0', STR_PAD_LEFT) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td width="15%">
                                        <div class="text-date">
                                            <?= date('d/m/Y', strtotime($row['created_at'])) ?>
                                            <br>
                                            <small class="text-muted"><?= date('H:i', strtotime($row['created_at'])) ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="pengadaan-info">
                                            <div class="fw-semibold">PO-<?= str_pad($row['idpengadaan'], 4, '0', STR_PAD_LEFT) ?></div>
                                            <small class="text-muted">
                                                Pesan: <?= date('d/m/Y', strtotime($row['tgl_pesan'])) ?>
                                            </small>
                                        </div>
                                    </td>
                                    <td width="15%">
                                        <div class="user-info">
                                            <div class="fw-semibold"><?= $row['username'] ?></div>
                                            <small class="text-muted">Petugas</small>
                                        </div>
                                    </td>
                                    <td width="10%" class="text-center">
                                        <?php if($row['status'] == '1'): ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Selesai
                                            </span>
                                        <?php elseif($row['status'] == '2'): ?>
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock me-1"></i>Proses
                                            </span>
                                        <?php elseif($row['status'] == '3'): ?>
                                            <span class="badge bg-info">
                                                <i class="fas fa-truck me-1"></i>Diterima
                                            </span>
                                        <?php elseif($row['status'] == '0'): ?>
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-times me-1"></i>Dibatalkan
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-primary">
                                                <i class="fas fa-question me-1"></i>Unknown
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td width="15%" class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button class="btn btn-outline-info" 
                                                    onclick="showDetail(<?= $row['idpenerimaan'] ?>)"
                                                    data-bs-toggle="tooltip" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-primary"
                                                    onclick="printReceipt(<?= $row['idpenerimaan'] ?>)"
                                                    data-bs-toggle="tooltip" title="Cetak Invoice">
                                                <i class="fas fa-print"></i>
                                            </button>
                                            <a href="index.php?page=pengadaan&filter=all" 
                                            class="btn btn-outline-secondary"
                                            data-bs-toggle="tooltip" title="Lihat PO">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if(empty($data_penerimaan)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-check-circle fa-3x text-muted mb-3"></i>
                                            <h5>Belum ada penerimaan barang</h5>
                                            <p class="text-muted">Mulai dengan menerima barang dari pengadaan</p>
                                            <a href="index.php?page=penerimaan&action=create" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i>Proses Penerimaan Pertama
                                            </a>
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
                            Menampilkan <span id="showingStart">1</span>-<span id="showingEnd"><?= min(10, count($data_penerimaan)) ?></span> 
                            dari <span id="totalItems"><?= count($data_penerimaan) ?></span> penerimaan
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

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-boxes me-2"></i>
                    Detail Barang Diterima: <span id="modalPenerimaanId" class="fw-bold"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Informasi Penerimaan</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="120"><strong>No. Penerimaan</strong></td>
                                <td id="infoNoPenerimaan">-</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal</strong></td>
                                <td id="infoTanggal">-</td>
                            </tr>
                            <tr>
                                <td><strong>Referensi PO</strong></td>
                                <td id="infoRefPO">-</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Informasi Petugas</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="120"><strong>Petugas</strong></td>
                                <td id="infoPetugas">-</td>
                            </tr>
                            <tr>
                                <td><strong>Total Items</strong></td>
                                <td id="infoTotalItems">-</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">#</th>
                                <th>Nama Barang</th>
                                <th width="21%" class="text-end">Jumlah Diterima</th>
                                <th width="20%" class="text-end">Harga Satuan</th>
                                <th width="20%" class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="detailContent">
                            <tr>
                                <td colspan="5" class="text-center text-muted">Loading data...</td>
                            </tr>
                        </tbody>
                        <tfoot id="detailFooter" style="display: none;" class="table-light">
                            <tr class="table-success">
                                <td colspan="4" class="text-end fw-bold fs-6">Total Nilai:</td>
                                <td class="text-end fw-bold fs-6" id="footerTotal">0</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
                <button type="button" class="btn btn-success" onclick="printReceiptFromModal()">
                    <i class="fas fa-print me-1"></i> Cetak BA
                </button>
            </div>
        </div>
    </div>
</div>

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

.receive-badge {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #198754, #20c997);
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.pengadaan-info {
    line-height: 1.4;
}

.user-info {
    line-height: 1.4;
}

.text-date {
    line-height: 1.4;
}

.empty-state {
    padding: 2rem 1rem;
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
}

.table-hover tbody tr:hover {
    background-color: rgba(25, 135, 84, 0.04);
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
let currentPenerimaanId = null;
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
    
    // Store all rows for filtering
    allRows = Array.from(document.querySelectorAll('.penerimaan-row'));
    
    // Initialize pagination
    updatePagination();
});

function showDetail(id) {
    currentPenerimaanId = id;
    const penerimaanNumber = 'RCV-' + id.toString().padStart(4, '0');
    
    // Update modal title
    document.getElementById('modalPenerimaanId').innerText = penerimaanNumber;
    
    const tbody = document.getElementById('detailContent');
    const footer = document.getElementById('detailFooter');
    
    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Loading data...</td></tr>';
    footer.style.display = 'none';
    
    // Reset info fields
    resetInfoFields();
    
    const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
    detailModal.show();

    // Ambil data detail dari API
    fetch(`index.php?page=penerimaan&action=detail_json&id=${id}`)
    .then(res => {
        if (!res.ok) {
            throw new Error('Network response was not ok');
        }
        return res.json();
    })
    .then(data => {
        console.log('Detail penerimaan data received:', data);
        
        tbody.innerHTML = '';
        
        if(data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        Tidak ada data barang diterima
                    </td>
                </tr>
            `;
            return;
        }
        
        let totalNilai = 0;
        data.forEach((item, index) => {
            const subtotal = parseFloat(item.sub_total_terima) || 0;
            totalNilai += subtotal;
            
            tbody.innerHTML += `
                <tr>
                    <td class="text-center">${index + 1}</td>
                    <td>${item.nama}</td>
                    <td class="text-end fw-bold text-success">${numberFormat(item.jumlah_terima)}</td>
                    <td class="text-end">Rp ${numberFormat(item.harga_satuan_terima)}</td>
                    <td class="text-end fw-bold text-success">Rp ${numberFormat(subtotal)}</td>
                </tr>
            `;
        });
        
        // Update footer
        document.getElementById('footerTotal').textContent = 'Rp ' + numberFormat(totalNilai);
        footer.style.display = '';
        
        // Update additional info
        updateAdditionalInfo(id, data);
    })
    .catch(error => {
        console.error('Error fetching detail:', error);
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-danger py-4">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Terjadi kesalahan saat memuat data
                </td>
            </tr>
        `;
    });
}

function resetInfoFields() {
    document.getElementById('infoNoPenerimaan').textContent = '-';
    document.getElementById('infoTanggal').textContent = '-';
    document.getElementById('infoRefPO').textContent = '-';
    document.getElementById('infoPetugas').textContent = '-';
    document.getElementById('infoTotalItems').textContent = '-';
}

function updateAdditionalInfo(id, items) {
    // Cari row yang sesuai berdasarkan data attribute
    const foundRow = document.querySelector(`tr[data-id="${id}"]`);
    
    if (foundRow) {
        const pengadaanId = foundRow.getAttribute('data-pengadaan');
        const tanggal = foundRow.getAttribute('data-tanggal');
        const petugas = foundRow.getAttribute('data-petugas');
        
        // Format tanggal
        const dateObj = new Date(tanggal);
        const formattedDate = dateObj.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
        
        // Update info fields
        document.getElementById('infoNoPenerimaan').textContent = 'RCV-' + id.toString().padStart(4, '0');
        document.getElementById('infoTanggal').textContent = formattedDate;
        document.getElementById('infoRefPO').textContent = 'PO-' + pengadaanId.toString().padStart(4, '0');
        document.getElementById('infoPetugas').textContent = petugas;
        document.getElementById('infoTotalItems').textContent = items.length + ' items';
    }
}

function printReceipt(id) {
    const printWindow = window.open('', '_blank', 'width=800,height=600');
    const receiptNumber = 'RCV-' + id.toString().padStart(4, '0');
    
    printWindow.document.write(`
        <html>
            <head>
                <title>Berita Acara ${receiptNumber}</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
                    .info-table { width: 100%; margin-bottom: 20px; }
                    .detail-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                    .detail-table th, .detail-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    .detail-table th { background-color: #f2f2f2; }
                    .text-end { text-align: right; }
                    .total-section { margin-top: 20px; text-align: right; font-weight: bold; }
                    .signature { margin-top: 50px; }
                    @media print {
                        body { margin: 0; }
                        .no-print { display: none; }
                    }
                </style>
            </head>
            <body>
                <div class="header">
                    <h2>BERITA ACARA PENERIMAAN BARANG</h2>
                    <h3>${receiptNumber}</h3>
                </div>
                
                <div style="text-align: center; margin-bottom: 30px;">
                    <em>Data akan dimuat otomatis...</em>
                </div>
                
                <div class="no-print" style="text-align: center; margin-top: 20px;">
                    <button onclick="window.print()">Print</button>
                    <button onclick="window.close()">Tutup</button>
                </div>
                
                <script>
                    // Redirect to print view
                    window.location.href = 'index.php?page=penerimaan&action=print&id=${id}';
                <\/script>
            </body>
        </html>
    `);
    
    printWindow.document.close();
}

function printReceiptFromModal() {
    if (currentPenerimaanId) {
        printReceipt(currentPenerimaanId);
    }
}

function exportToExcel() {
    const table = document.getElementById('penerimaanTable');
    const html = table.outerHTML;
    const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `penerimaan-${new Date().toISOString().split('T')[0]}.xls`;
    a.click();
    URL.revokeObjectURL(url);
}

document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('.penerimaan-row');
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
    const rows = document.querySelectorAll('.penerimaan-row');
    rows.forEach(row => row.style.display = '');
    document.getElementById('tableCount').textContent = rows.length;
    updatePagination();
}

function sortTable() {
    const sortBy = document.getElementById('sortSelect').value;
    const tbody = document.querySelector('#penerimaanTable tbody');
    const rows = Array.from(tbody.querySelectorAll('.penerimaan-row'));
    
    rows.sort((a, b) => {
        const idA = parseInt(a.getAttribute('data-id'));
        const idB = parseInt(b.getAttribute('data-id'));
        const dateA = new Date(a.getAttribute('data-tanggal'));
        const dateB = new Date(b.getAttribute('data-tanggal'));
        
        switch(sortBy) {
            case 'newest':
                return dateB - dateA;
            case 'oldest':
                return dateA - dateB;
            case 'id_asc':
                return idA - idB;
            case 'id_desc':
                return idB - idA;
            default:
                return 0;
        }
    });
    
    // Clear and re-append sorted rows
    rows.forEach(row => tbody.appendChild(row));
    updatePagination();
}

function updatePagination() {
    itemsPerPage = parseInt(document.getElementById('itemsPerPage').value);
    const visibleRows = Array.from(document.querySelectorAll('.penerimaan-row'))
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
    pagination.innerHTML = '';
    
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

function numberFormat(number) {
    return new Intl.NumberFormat('id-ID').format(number);
}
</script>

<?php require_once 'views/layouts/footer.php'; ?>