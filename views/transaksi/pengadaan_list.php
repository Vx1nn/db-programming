<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <div>
                    <h1 class="h2">Data Pengadaan Barang</h1>
                    <p class="text-muted mb-0">Kelola purchase order dan monitoring status pengadaan</p>
                </div>
                
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-3">
                        <a href="index.php?page=pengadaan&action=create" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Buat Pengadaan
                        </a>
                    </div>
                </div>
            </div>

            <?php if(isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['flash_type']; ?> alert-dismissible fade show">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-<?php echo $_SESSION['flash_type'] == 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                        <div>
                            <?php 
                                echo $_SESSION['flash_message']; 
                                unset($_SESSION['flash_message']);
                                unset($_SESSION['flash_type']);
                            ?>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card stat-card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="mb-0"><?= count($data_pengadaan) ?></h3>
                                    <small>Total Pengadaan</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-shopping-cart"></i>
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
                                        <?= count(array_filter($data_pengadaan, function($item) { 
                                            return $item['status'] == '1'; 
                                        })) ?>
                                    </h3>
                                    <small>Dalam Proses</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-clock"></i>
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
                                        <?= count(array_filter($data_pengadaan, function($item) { 
                                            return $item['status'] == '0'; 
                                        })) ?>
                                    </h3>
                                    <small>Selesai</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-check-circle"></i>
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
                                        Rp <?= number_format(array_sum(array_column($data_pengadaan, 'total_nilai')), 0, ',', '.') ?>
                                    </h3>
                                    <small>Total Nilai</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-coins"></i>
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
                            <h6 class="card-title mb-3">Filter Status Pengadaan</h6>
                            <div class="btn-group segmented-control" role="group">
                                <input type="radio" class="btn-check" name="filterStatus" id="filterAll" 
                                    autocomplete="off" <?= ($filter == 'all') ? 'checked' : '' ?>>
                                <label class="btn btn-outline-primary" for="filterAll" onclick="toggleFilter('all')">
                                    <i class="fas fa-layer-group me-1"></i>Semua
                                </label>

                                <input type="radio" class="btn-check" name="filterStatus" id="filterProses" 
                                    autocomplete="off" <?= ($filter == 'proses') ? 'checked' : '' ?>>
                                <label class="btn btn-outline-primary" for="filterProses" onclick="toggleFilter('proses')">
                                    <i class="fas fa-clock me-1"></i>Proses
                                </label>

                                <input type="radio" class="btn-check" name="filterStatus" id="filterSelesai" 
                                    autocomplete="off" <?= ($filter == 'selesai') ? 'checked' : '' ?>>
                                <label class="btn btn-outline-primary" for="filterSelesai" onclick="toggleFilter('selesai')">
                                    <i class="fas fa-check-circle me-1"></i>Selesai
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Urutkan Berdasarkan</label>
                                    <select class="form-select" id="sortSelect" onchange="sortTable()">
                                        <option value="newest">Terbaru</option>
                                        <option value="oldest">Terlama</option>
                                        <option value="total_asc">Total (Kecil-Besar)</option>
                                        <option value="total_desc">Total (Besar-Kecil)</option>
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
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" placeholder="Cari vendor, nomor PO, atau user..." id="searchInput">
                                <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>Daftar Pengadaan
                        <span class="badge bg-primary ms-2" id="tableCount"><?= count($data_pengadaan) ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="pengadaanTable">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th width="15%">No. PO</th>
                                    <th width="15%">Tanggal</th>
                                    <th>Vendor</th>
                                    <th width="12%" class="text-end">Total</th>
                                    <th width="10%" class="text-center">Status</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($data_pengadaan as $index => $row): ?>
                                <tr class="pengadaan-row" 
                                    data-id="<?= $row['idpengadaan'] ?>"
                                    data-status="<?= $row['status'] ?>"
                                    data-vendor="<?= htmlspecialchars($row['nama_vendor']) ?>"
                                    data-tanggal="<?= date('Y-m-d H:i:s', strtotime($row['created_at'])) ?>"
                                    data-user="<?= $row['username'] ?>"
                                    data-total="<?= $row['total_nilai'] ?? 0 ?>"
                                    data-subtotal="<?= $row['sub_total_nilai'] ?? 0 ?>"
                                    data-ppn="<?= $row['ppn'] ?? 0 ?>">
                                    <td width="5%" class="text-center"><?= $index + 1 ?></td>
                                    <td width="15%">
                                        <div class="d-flex align-items-center">
                                            <div class="po-badge me-2">
                                                <i class="fas fa-file-invoice"></i>
                                            </div>
                                            <div>
                                                <strong>PO-<?= str_pad($row['idpengadaan'], 4, '0', STR_PAD_LEFT) ?></strong>
                                                <br>
                                                <small class="text-muted">by <?= $row['username'] ?></small>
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
                                        <div class="vendor-info">
                                            <strong><?= htmlspecialchars($row['nama_vendor']) ?></strong>
                                            <?php if($row['status'] == '1'): ?>
                                                <span class="badge bg-warning bg-opacity-20 text-dark ms-2">
                                                    <i class="fas fa-clock me-1"></i>Waiting
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td width="12%" class="text-end">
                                        <div class="amount-display">
                                            <strong class="text-success">Rp <?= number_format($row['total_nilai'] ?? 0, 0, ',', '.') ?></strong>
                                        </div>
                                    </td>
                                    <td width="10%" class="text-center">
                                        <?php if($row['status'] == '1'): ?>
                                            <span class="badge bg-warning text-dark status-badge">
                                                <i class="fas fa-clock me-1"></i> Proses
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success status-badge">
                                                <i class="fas fa-check me-1"></i> Selesai
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td width="15%" class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button class="btn btn-outline-info" 
                                                    onclick="showDetail(<?= $row['idpengadaan'] ?>)"
                                                    data-bs-toggle="tooltip" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            
                                            <?php if($row['status'] == '1'): ?>
                                                <a href="index.php?page=penerimaan&action=create&idpengadaan=<?= $row['idpengadaan'] ?>" 
                                                   class="btn btn-outline-success"
                                                   data-bs-toggle="tooltip" title="Terima Barang">
                                                    <i class="fas fa-check-circle"></i>
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-outline-secondary" disabled
                                                        data-bs-toggle="tooltip" title="Sudah Selesai">
                                                    <i class="fas fa-check-double"></i>
                                                </button>
                                            <?php endif; ?>
                                            
                                            <button class="btn btn-outline-primary"
                                                    onclick="printInvoice(<?= $row['idpengadaan'] ?>)"
                                                    data-bs-toggle="tooltip" title="Cetak Invoice">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if(empty($data_pengadaan)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                            <h5>Belum ada pengadaan</h5>
                                            <p class="text-muted">Mulai dengan membuat pengadaan baru</p>
                                            <a href="index.php?page=pengadaan&action=create" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i>Buat Pengadaan Pertama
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
                            Menampilkan <span id="showingStart">1</span>-<span id="showingEnd"><?= min(10, count($data_pengadaan)) ?></span> 
                            dari <span id="totalItems"><?= count($data_pengadaan) ?></span> pengadaan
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
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-invoice me-2"></i>
                    Detail Purchase Order: <span id="modalPengadaanId" class="fw-bold"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Informasi PO</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="120"><strong>No. PO</strong></td>
                                <td id="infoNoPO">-</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal</strong></td>
                                <td id="infoTanggal">-</td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td id="infoStatus">-</td>
                            </tr>
                            <tr>
                                <td><strong>Total Nilai</strong></td>
                                <td id="infoTotal">-</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Informasi Vendor</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="120"><strong>Vendor</strong></td>
                                <td id="infoVendor">-</td>
                            </tr>
                            <tr>
                                <td><strong>Dibuat Oleh</strong></td>
                                <td id="infoUser">-</td>
                            </tr>
                            <tr>
                                <td><strong>Items</strong></td>
                                <td id="infoItems">-</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">#</th>
                                <th width="30%">Nama Barang</th>
                                <th width="20%" class="text-end">Harga Satuan</th>
                                <th width="15%" class="text-end">Jumlah</th>
                                <th width="20%" class="text-end">Sub Total</th>
                            </tr>
                        </thead>
                        <tbody id="detailBody">
                            <tr>
                                <td colspan="5" class="text-center text-muted">Loading data...</td>
                            </tr>
                        </tbody>
                        <tfoot id="detailFooter" style="display: none;" class="table-light">
                            <tr>
                                <td colspan="3" rowspan="3" class="align-middle">
                                    <small class="text-muted">* Harga sudah termasuk perhitungan sistem</small>
                                </td>
                                <td class="text-end fw-bold">Sub Total:</td>
                                <td class="text-end fw-bold" id="footerSubTotal">0</td>
                            </tr>
                            <tr>
                                <td class="text-end fw-bold">PPN (10%):</td>
                                <td class="text-end fw-bold" id="footerPpn">0</td>
                            </tr>
                            <tr class="table-primary">
                                <td class="text-end fw-bold fs-6">Total:</td>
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
                <button type="button" class="btn btn-primary" onclick="printInvoiceFromModal()">
                    <i class="fas fa-print me-1"></i> Cetak Invoice
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.segmented-control .btn {
    border-radius: 0;
    padding: 0.5rem 1rem;
}

.segmented-control .btn:first-of-type {
    border-top-left-radius: 0.375rem;
    border-bottom-left-radius: 0.375rem;
}

.segmented-control .btn:last-of-type {
    border-top-right-radius: 0.375rem;
    border-bottom-right-radius: 0.375rem;
}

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

.po-badge {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #0d6efd, #0dcaf0);
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.vendor-info {
    line-height: 1.4;
}

.amount-display {
    line-height: 1.4;
}

.status-badge {
    font-size: 0.75rem;
    padding: 0.35rem 0.7rem;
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
    background-color: rgba(13, 110, 253, 0.04);
}

/* Responsive */
@media (max-width: 768px) {
    .segmented-control {
        width: 100%;
        margin-bottom: 1rem;
    }
    
    .segmented-control .btn {
        flex: 1;
        font-size: 0.8rem;
        padding: 0.4rem 0.5rem;
    }
    
    .stat-card .card-body {
        padding: 1rem;
    }
    
    .stat-card h3 {
        font-size: 1.5rem;
    }
}
</style>

<script>
let currentPengadaanId = null;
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
    allRows = Array.from(document.querySelectorAll('.pengadaan-row'));
    
    // Initialize pagination
    updatePagination();
});

function toggleFilter(status) {
    window.location.href = 'index.php?page=pengadaan&filter=' + status;
}

function showDetail(id) {
    currentPengadaanId = id;
    const poNumber = 'PO-' + id.toString().padStart(4, '0');
    
    // Update modal title
    document.getElementById('modalPengadaanId').innerText = poNumber;
    
    const tbody = document.getElementById('detailBody');
    const footer = document.getElementById('detailFooter');
    
    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Loading data...</td></tr>';
    footer.style.display = 'none';
    
    // Reset info fields
    resetInfoFields();
    
    const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
    detailModal.show();

    // Ambil data detail dari API
    fetch(`index.php?page=pengadaan&action=detail_json&id=${id}`)
    .then(res => {
        if (!res.ok) {
            throw new Error('Network response was not ok');
        }
        return res.json();
    })
    .then(data => {
        console.log('Detail data received:', data);
        
        tbody.innerHTML = '';
        
        if(data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        Tidak ada data detail
                    </td>
                </tr>
            `;
            return;
        }
        
        let subTotal = 0;
        data.forEach((row, index) => {
            subTotal += parseFloat(row.sub_total);
            
            tbody.innerHTML += `
                <tr>
                    <td class="text-center">${index + 1}</td>
                    <td>${row.nama}</td>
                    <td class="text-end">Rp ${numberFormat(row.harga_satuan)}</td>
                    <td class="text-end">${numberFormat(row.jumlah)}</td>
                    <td class="text-end fw-bold text-success">Rp ${numberFormat(row.sub_total)}</td>
                </tr>
            `;
        });
        
        // Update footer
        const ppn = subTotal * 0.10;
        const total = subTotal + ppn;
        
        document.getElementById('footerSubTotal').textContent = 'Rp ' + numberFormat(subTotal);
        document.getElementById('footerPpn').textContent = 'Rp ' + numberFormat(ppn);
        document.getElementById('footerTotal').textContent = 'Rp ' + numberFormat(total);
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
                    Terjadi kesalahan saat memuat data: ${error.message}
                </td>
            </tr>
        `;
    });
}

function resetInfoFields() {
    document.getElementById('infoNoPO').textContent = '-';
    document.getElementById('infoTanggal').textContent = '-';
    document.getElementById('infoStatus').textContent = '-';
    document.getElementById('infoTotal').textContent = '-';
    document.getElementById('infoVendor').textContent = '-';
    document.getElementById('infoUser').textContent = '-';
    document.getElementById('infoItems').textContent = '-';
}

function updateAdditionalInfo(id, items) {
    // Cari row yang sesuai berdasarkan data attribute
    const foundRow = document.querySelector(`tr[data-id="${id}"]`);
    
    if (foundRow) {
        const vendor = foundRow.getAttribute('data-vendor');
        const tanggal = foundRow.getAttribute('data-tanggal');
        const user = foundRow.getAttribute('data-user');
        const total = foundRow.getAttribute('data-total');
        const status = foundRow.getAttribute('data-status');
        
        // Format tanggal
        const dateObj = new Date(tanggal);
        const formattedDate = dateObj.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
        const formattedTime = dateObj.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit'
        });
        
        // Update info fields
        document.getElementById('infoNoPO').textContent = 'PO-' + id.toString().padStart(4, '0');
        document.getElementById('infoTanggal').textContent = `${formattedDate} ${formattedTime}`;
        
        // Update status badge
        const statusElement = foundRow.querySelector('.status-badge');
        if (statusElement) {
            document.getElementById('infoStatus').innerHTML = statusElement.outerHTML;
        } else {
            document.getElementById('infoStatus').textContent = status == '1' ? 'Proses' : 'Selesai';
        }
        
        document.getElementById('infoTotal').textContent = 'Rp ' + numberFormat(total);
        document.getElementById('infoVendor').textContent = vendor;
        document.getElementById('infoUser').textContent = user;
        document.getElementById('infoItems').textContent = items.length + ' items';
    }
}

function printInvoice(id) {
    const printWindow = window.open('', '_blank', 'width=800,height=600');
    const poNumber = 'PO-' + id.toString().padStart(4, '0');
    
    printWindow.document.write(`
        <html>
            <head>
                <title>Invoice ${poNumber}</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
                    .info-table { width: 100%; margin-bottom: 20px; }
                    .detail-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                    .detail-table th, .detail-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    .detail-table th { background-color: #f2f2f2; }
                    .text-end { text-align: right; }
                    .total-section { margin-top: 20px; text-align: right; font-weight: bold; }
                    @media print {
                        body { margin: 0; }
                        .no-print { display: none; }
                    }
                </style>
            </head>
            <body>
                <div class="header">
                    <h1>PURCHASE ORDER</h1>
                    <h2>${poNumber}</h2>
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
                    window.location.href = 'index.php?page=pengadaan&action=print&id=${id}';
                <\/script>
            </body>
        </html>
    `);
    
    printWindow.document.close();
}

function printInvoiceFromModal() {
    if (currentPengadaanId) {
        printInvoice(currentPengadaanId);
    }
}

function exportToExcel() {
    const table = document.getElementById('pengadaanTable');
    const html = table.outerHTML;
    const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `pengadaan-${new Date().toISOString().split('T')[0]}.xls`;
    a.click();
    URL.revokeObjectURL(url);
}

// Search functionality
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('.pengadaan-row');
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
    const rows = document.querySelectorAll('.pengadaan-row');
    rows.forEach(row => row.style.display = '');
    document.getElementById('tableCount').textContent = rows.length;
    updatePagination();
}

function sortTable() {
    const sortBy = document.getElementById('sortSelect').value;
    const tbody = document.querySelector('#pengadaanTable tbody');
    const rows = Array.from(tbody.querySelectorAll('.pengadaan-row'));
    
    rows.sort((a, b) => {
        const idA = parseInt(a.getAttribute('data-id'));
        const idB = parseInt(b.getAttribute('data-id'));
        const dateA = new Date(a.getAttribute('data-tanggal'));
        const dateB = new Date(b.getAttribute('data-tanggal'));
        const totalA = parseFloat(a.getAttribute('data-total'));
        const totalB = parseFloat(b.getAttribute('data-total'));
        
        switch(sortBy) {
            case 'newest':
                return dateB - dateA;
            case 'oldest':
                return dateA - dateB;
            case 'total_asc':
                return totalA - totalB;
            case 'total_desc':
                return totalB - totalA;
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
    const visibleRows = Array.from(document.querySelectorAll('.pengadaan-row'))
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

function numberFormat(number) {
    return new Intl.NumberFormat('id-ID').format(number);
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<?php require_once 'views/layouts/footer.php'; ?>