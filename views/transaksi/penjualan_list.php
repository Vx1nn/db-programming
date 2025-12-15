<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <div>
                    <h1 class="h2">Data Penjualan Barang</h1>
                    <p class="text-muted mb-0">Kelola transaksi penjualan dan monitor performa kasir</p>
                </div>
                
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="index.php?page=penjualan&action=create" class="btn btn-success">
                            <i class="fas fa-cash-register me-1"></i> Kasir Baru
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
                                    <h3 class="mb-0"><?= count($data_penjualan) ?></h3>
                                    <small>Total Transaksi</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-receipt"></i>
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
                                        Rp <?= number_format(array_sum(array_column($data_penjualan, 'total_nilai')), 0, ',', '.') ?>
                                    </h3>
                                    <small>Total Pendapatan</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-money-bill-wave"></i>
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
                                        <?= count(array_unique(array_column($data_penjualan, 'username'))) ?>
                                    </h3>
                                    <small>Kasir Aktif</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-user-tie"></i>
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
                                        Rp <?= number_format(array_sum(array_column($data_penjualan, 'total_nilai')) / max(count($data_penjualan), 1), 0, ',', '.') ?>
                                    </h3>
                                    <small>Rata-rata/Transaksi</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h6 class="card-title mb-3">Filter & Pencarian</h6>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" placeholder="Cari no. transaksi, kasir, atau total..." id="searchInput">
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
                                        <option value="total_asc">Total (Kecil-Besar)</option>
                                        <option value="total_desc">Total (Besar-Kecil)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Rentang Waktu</label>
                                    <select class="form-select" id="timeRange" onchange="filterByTime()">
                                        <option value="all">Semua Waktu</option>
                                        <option value="today">Hari Ini</option>
                                        <option value="week">Minggu Ini</option>
                                        <option value="month">Bulan Ini</option>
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
                        <i class="fas fa-list me-2"></i>Riwayat Transaksi Penjualan
                        <span class="badge bg-primary ms-2" id="tableCount"><?= count($data_penjualan) ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="penjualanTable">
                            <thead class="table-dark">
                                <tr>
                                    <th width="8%" class="text-center">#</th>
                                    <th width="12%">No. Transaksi</th>
                                    <th width="15%">Waktu</th>
                                    <th width="15%">Kasir</th>
                                    <th width="12%" class="text-end">Subtotal</th>
                                    <th width="12%" class="text-end">PPN</th>
                                    <th width="15%" class="text-end">Grand Total</th>
                                    <th width="11%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($data_penjualan as $index => $row): ?>
                                <tr class="penjualan-row" 
                                    data-id="<?= $row['idpenjualan'] ?>"
                                    data-tanggal="<?= date('Y-m-d H:i:s', strtotime($row['created_at'])) ?>"
                                    data-kasir="<?= $row['username'] ?>"
                                    data-total="<?= $row['total_nilai'] ?>"
                                    data-subtotal="<?= $row['sub_total_nilai'] ?>"
                                    data-ppn="<?= $row['ppn'] ?>">
                                    <td width="8%" class="text-center"><?= $index + 1 ?></td>
                                    <td width="12%">
                                        <div class="d-flex align-items-center">
                                            <div class="transaction-badge me-2">
                                                <i class="fas fa-receipt"></i>
                                            </div>
                                            <div>
                                                <strong>TRX-<?= str_pad($row['idpenjualan'], 4, '0', STR_PAD_LEFT) ?></strong>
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
                                    <td width="15%">
                                        <div class="kasir-info">
                                            <div class="fw-semibold"><?= $row['username'] ?></div>
                                            <small class="text-muted">Kasir</small>
                                        </div>
                                    </td>
                                    <td width="12%" class="text-end">
                                        <div class="amount-display">
                                            Rp <?= number_format($row['sub_total_nilai'], 0, ',', '.') ?>
                                        </div>
                                    </td>
                                    <td width="12%" class="text-end">
                                        <div class="ppn-display text-info">
                                            Rp <?= number_format($row['ppn'], 0, ',', '.') ?>
                                        </div>
                                    </td>
                                    <td width="15%" class="text-end">
                                        <div class="total-display">
                                            <strong class="text-success">Rp <?= number_format($row['total_nilai'], 0, ',', '.') ?></strong>
                                        </div>
                                    </td>
                                    <td width="11%" class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button class="btn btn-outline-info" 
                                                    onclick="showStruk(<?= $row['idpenjualan'] ?>)"
                                                    data-bs-toggle="tooltip" title="Lihat Struk">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-primary"
                                                    onclick="printStruk(<?= $row['idpenjualan'] ?>)"
                                                    data-bs-toggle="tooltip" title="Print Struk">
                                                <i class="fas fa-print"></i>
                                            </button>
                                            <button class="btn btn-outline-secondary"
                                                    onclick="showAnalytics(<?= $row['idpenjualan'] ?>)"
                                                    data-bs-toggle="tooltip" title="Analisis">
                                                <i class="fas fa-chart-bar"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if(empty($data_penjualan)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-cash-register fa-3x text-muted mb-3"></i>
                                            <h5>Belum ada transaksi penjualan</h5>
                                            <p class="text-muted">Mulai dengan membuat transaksi penjualan baru</p>
                                            <a href="index.php?page=penjualan&action=create" class="btn btn-success">
                                                <i class="fas fa-cash-register me-1"></i>Buat Transaksi Pertama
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
                            Menampilkan <span id="showingStart">1</span>-<span id="showingEnd"><?= min(10, count($data_penjualan)) ?></span> 
                            dari <span id="totalItems"><?= count($data_penjualan) ?></span> transaksi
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

<div class="modal fade" id="strukModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-receipt me-2"></i>
                    Struk Transaksi: <span id="modalTransaksiId" class="fw-bold"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Informasi Transaksi</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="100"><strong>No. Transaksi</strong></td>
                                <td id="infoNoTransaksi">-</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal</strong></td>
                                <td id="infoTanggal">-</td>
                            </tr>
                            <tr>
                                <td><strong>Kasir</strong></td>
                                <td id="infoKasir">-</td>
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
                                <th width="10%" class="text-center">Qty</th>
                                <th width="20%" class="text-end">Harga Satuan</th>
                                <th width="20%" class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="strukContent">
                            <tr>
                                <td colspan="5" class="text-center text-muted">Loading data...</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" rowspan="3" class="align-middle">
                                    <small class="text-muted">* Harga sudah termasuk perhitungan sistem</small>
                                </td>
                                <td class="text-end"><strong>Subtotal</strong></td>
                                <td class="text-end" id="infoSubtotal">-</td>
                            </tr>
                            <tr>
                                <td class="text-end"><strong>PPN (10%)</strong></td>
                                <td class="text-end" id="infoPpn">-</td>
                            </tr>
                            <tr class="table-success">
                                <td class="text-end"><strong>Total</strong></td>
                                <td class="text-end fw-bold" id="infoTotal">-</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
                <button type="button" class="btn btn-success" onclick="printStrukFromModal()">
                    <i class="fas fa-print me-1"></i> Print Struk
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Analytics Modal -->
<div class="modal fade" id="analyticsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-chart-bar me-2"></i>
                    Analisis Transaksi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="analyticsContent">
                    Loading analytics...
                </div>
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

.transaction-badge {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #198754, #20c997);
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.kasir-info {
    line-height: 1.4;
}

.amount-display {
    line-height: 1.4;
}

.ppn-display {
    line-height: 1.4;
}

.total-display {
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
let currentTransaksiId = null;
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
    allRows = Array.from(document.querySelectorAll('.penjualan-row'));
    
    // Initialize pagination
    updatePagination();
    
    // Calculate today's performance
    calculateTodayPerformance();
});

function calculateTodayPerformance() {
    const today = new Date().toDateString();
    const todayTransactions = allRows.filter(row => {
        const rowDate = new Date(row.getAttribute('data-tanggal')).toDateString();
        return rowDate === today;
    });
    
    const todayRevenue = todayTransactions.reduce((sum, row) => {
        return sum + parseFloat(row.getAttribute('data-total'));
    }, 0);
    
    // Update today's performance
    document.getElementById('todayTransactions').textContent = todayTransactions.length;
    document.getElementById('todayRevenue').textContent = 'Rp ' + numberFormat(todayRevenue);
    // Note: Items sold would require additional API call or data attribute
}

function showStruk(id) {
    currentTransaksiId = id;
    const transaksiNumber = 'TRX-' + id.toString().padStart(4, '0');
    
    // Update modal title
    document.getElementById('modalTransaksiId').innerText = transaksiNumber;
    
    const tbody = document.getElementById('strukContent');
    
    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Loading data...</td></tr>';
    
    // Reset info fields
    resetInfoFields();
    
    const strukModal = new bootstrap.Modal(document.getElementById('strukModal'));
    strukModal.show();

    // Ambil data detail dari API
    fetch('index.php?page=penjualan&action=detail_json&id=' + id)
        .then(res => {
            if (!res.ok) {
                throw new Error('Network response was not ok');
            }
            return res.text();
        })
        .then(text => {
            try {
                const data = JSON.parse(text);
                
                tbody.innerHTML = '';
                
                if(data.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Tidak ada data transaksi
                            </td>
                        </tr>
                    `;
                    return;
                }

                let grandTotal = 0;
                data.forEach((item, index) => {
                    const subtotal = parseFloat(item.sub_total) || 0;
                    grandTotal += subtotal;
                    
                    tbody.innerHTML += `
                        <tr>
                            <td class="text-center">${index + 1}</td>
                            <td>${item.nama}</td>
                            <td class="text-center fw-bold">${numberFormat(item.jumlah)}</td>
                            <td class="text-end">Rp ${numberFormat(item.harga_satuan)}</td>
                            <td class="text-end fw-bold text-success">Rp ${numberFormat(subtotal)}</td>
                        </tr>
                    `;
                });
                
                // Update additional info
                updateAdditionalInfo(id, data, grandTotal);
                
            } catch (e) {
                console.error('Error parsing JSON:', e);
                console.log('Server Response:', text);
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center text-danger py-4">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Terjadi kesalahan saat memuat data
                        </td>
                    </tr>
                `;
            }
        })
        .catch(error => {
            console.error('Error fetching detail:', error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-danger py-4">
                        <i class="fas fa-unlink me-2"></i>
                        Koneksi gagal
                    </td>
                </tr>
            `;
        });
}

function resetInfoFields() {
    document.getElementById('infoNoTransaksi').textContent = '-';
    document.getElementById('infoTanggal').textContent = '-';
    document.getElementById('infoKasir').textContent = '-';
    document.getElementById('infoSubtotal').textContent = '-';
    document.getElementById('infoPpn').textContent = '-';
    document.getElementById('infoTotal').textContent = '-';
}

function updateAdditionalInfo(id, items, grandTotal) {
    // Cari row yang sesuai berdasarkan data attribute
    const foundRow = document.querySelector(`tr[data-id="${id}"]`);
    
    if (foundRow) {
        const kasir = foundRow.getAttribute('data-kasir');
        const tanggal = foundRow.getAttribute('data-tanggal');
        const subtotal = foundRow.getAttribute('data-subtotal');
        const ppn = foundRow.getAttribute('data-ppn');
        const total = foundRow.getAttribute('data-total');
        
        // Format tanggal
        const dateObj = new Date(tanggal);
        const formattedDate = dateObj.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        // Update info fields
        document.getElementById('infoNoTransaksi').textContent = 'TRX-' + id.toString().padStart(4, '0');
        document.getElementById('infoTanggal').textContent = formattedDate;
        document.getElementById('infoKasir').textContent = kasir;
        document.getElementById('infoSubtotal').textContent = 'Rp ' + numberFormat(subtotal);
        document.getElementById('infoPpn').textContent = 'Rp ' + numberFormat(ppn);
        document.getElementById('infoTotal').textContent = 'Rp ' + numberFormat(total);
    }
}

function printStruk(id) {
    const printWindow = window.open('', '_blank', 'width=400,height=600');
    const transaksiNumber = 'TRX-' + id.toString().padStart(4, '0');
    
    printWindow.document.write(`
        <html>
            <head>
                <title>Struk ${transaksiNumber}</title>
                <style>
                    body { 
                        font-family: 'Courier New', monospace; 
                        margin: 10px;
                        font-size: 12px;
                    }
                    .header { text-align: center; margin-bottom: 10px; }
                    .divider { border-top: 1px dashed #000; margin: 10px 0; }
                    .text-right { text-align: right; }
                    .text-center { text-align: center; }
                    .bold { font-weight: bold; }
                    @media print {
                        body { margin: 0; }
                    }
                </style>
            </head>
            <body>
                <div class="header">
                    <div class="bold">EDUINVENTORY POS</div>
                    <div>Struk Transaksi</div>
                    <div>${transaksiNumber}</div>
                    <div id="printDate">Loading...</div>
                </div>
                
                <div class="divider"></div>
                
                <div id="printContent">
                    Loading items...
                </div>
                
                <div class="divider"></div>
                
                <div id="printTotal" class="text-right bold">
                    Total: Loading...
                </div>
                
                <div class="text-center" style="margin-top: 20px;">
                    Terima kasih atas kunjungannya
                </div>
                
                <script>
                    // Load data for print
                    fetch('index.php?page=penjualan&action=detail_json&id=${id}')
                        .then(res => res.json())
                        .then(data => {
                            let content = '';
                            let total = 0;
                            
                            data.forEach(item => {
                                const subtotal = item.sub_total || 0;
                                total += parseFloat(subtotal);
                                content += \`
                                    <div>\${item.nama}</div>
                                    <div>\${item.jumlah} x Rp \${(\${item.harga_satuan}).toLocaleString('id-ID')}</div>
                                    <div class="text-right">Rp \${subtotal.toLocaleString('id-ID')}</div>
                                    <br>
                                \`;
                            });
                            
                            document.getElementById('printContent').innerHTML = content;
                            document.getElementById('printTotal').innerHTML = \`Total: Rp \${total.toLocaleString('id-ID')}\`;
                            document.getElementById('printDate').textContent = new Date().toLocaleString('id-ID');
                            
                            // Auto print after loading
                            setTimeout(() => {
                                window.print();
                                // window.close();
                            }, 500);
                        });
                <\/script>
            </body>
        </html>
    `);
    
    printWindow.document.close();
}

function printStrukFromModal() {
    if (currentTransaksiId) {
        printStruk(currentTransaksiId);
    }
}

function showAnalytics(id) {
    // Simple analytics display
    const analyticsModal = new bootstrap.Modal(document.getElementById('analyticsModal'));
    const content = document.getElementById('analyticsContent');
    
    content.innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Memuat analisis...</p>
        </div>
    `;
    
    analyticsModal.show();
    
    // Simulate analytics data
    setTimeout(() => {
        content.innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Fitur analisis lengkap akan segera hadir!
            </div>
            <div class="row text-center">
                <div class="col-md-6">
                    <div class="fw-bold text-primary">5 Items</div>
                    <small>Total Barang</small>
                </div>
                <div class="col-md-6">
                    <div class="fw-bold text-success">Rp 250.000</div>
                    <small>Rata-rata/Item</small>
                </div>
            </div>
        `;
    }, 1000);
}

function quickSale() {
    window.location.href = 'index.php?page=penjualan&action=create&quick=1';
}

function viewStock() {
    window.location.href = 'index.php?page=laporan_stok';
}

function generateReport() {
    showAlert('Fitur laporan harian akan segera hadir!', 'info');
}

function exportToExcel() {
    const table = document.getElementById('penjualanTable');
    const html = table.outerHTML;
    const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `penjualan-${new Date().toISOString().split('T')[0]}.xls`;
    a.click();
    URL.revokeObjectURL(url);
}

// Search functionality
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('.penjualan-row');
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
    const rows = document.querySelectorAll('.penjualan-row');
    rows.forEach(row => row.style.display = '');
    document.getElementById('tableCount').textContent = rows.length;
    updatePagination();
}

function sortTable() {
    const sortBy = document.getElementById('sortSelect').value;
    const tbody = document.querySelector('#penjualanTable tbody');
    const rows = Array.from(tbody.querySelectorAll('.penjualan-row'));
    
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

function filterByTime() {
    const timeRange = document.getElementById('timeRange').value;
    const rows = document.querySelectorAll('.penjualan-row');
    const now = new Date();
    
    rows.forEach(row => {
        const rowDate = new Date(row.getAttribute('data-tanggal'));
        let showRow = true;
        
        switch(timeRange) {
            case 'today':
                showRow = rowDate.toDateString() === now.toDateString();
                break;
            case 'week':
                const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
                showRow = rowDate >= weekAgo;
                break;
            case 'month':
                const monthAgo = new Date(now.getFullYear(), now.getMonth() - 1, now.getDate());
                showRow = rowDate >= monthAgo;
                break;
            default:
                showRow = true;
        }
        
        row.style.display = showRow ? '' : 'none';
    });
    
    updatePagination();
}

function updatePagination() {
    itemsPerPage = parseInt(document.getElementById('itemsPerPage')?.value || 10);
    const visibleRows = Array.from(document.querySelectorAll('.penjualan-row'))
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