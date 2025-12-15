<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h3 mb-1">Proses Penerimaan Barang</h2>
                    <p class="text-muted mb-0">Terima barang dari purchase order yang sedang berjalan</p>
                </div>
                <div class="btn-group">
                    <a href="index.php?page=penerimaan" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>

            <!-- Progress Steps -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="steps">
                        <div class="step completed">
                            <div class="step-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <div class="step-label">Pilih PO</div>
                        </div>
                        <div class="step active">
                            <div class="step-icon">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <div class="step-label">Input Penerimaan</div>
                        </div>
                        <div class="step">
                            <div class="step-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="step-label">Konfirmasi</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Form Section -->
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-truck-loading me-2"></i>Form Penerimaan Barang
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="index.php?page=penerimaan&action=save" method="POST" id="formPenerimaan">
                                <!-- PO Selection -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Pilih Purchase Order <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light">
                                            <i class="fas fa-shopping-cart"></i>
                                        </span>
                                        <select name="idpengadaan" id="selectPengadaan" class="form-select" required>
                                            <option value="">-- Pilih Purchase Order --</option>
                                            <?php foreach($pengadaan_list as $p): ?>
                                                <option value="<?= $p['idpengadaan'] ?>" 
                                                        data-vendor="<?= $p['nama_vendor'] ?>"
                                                        data-tanggal="<?= date('d/m/Y', strtotime($p['created_at'])) ?>"
                                                        data-total="<?= $p['total_nilai'] ?? 0 ?>">
                                                    PO-<?= str_pad($p['idpengadaan'], 4, '0', STR_PAD_LEFT) ?> - <?= $p['nama_vendor'] ?> 
                                                    (<?= date('d/m/Y', strtotime($p['created_at'])) ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="button" class="btn btn-success" onclick="loadItems()" id="loadBtn">
                                            <i class="fas fa-sync-alt me-1"></i>Load Barang
                                        </button>
                                    </div>
                                    <div class="form-text">Pilih PO dengan status "Proses" untuk menerima barang</div>
                                    
                                    <!-- PO Info Card -->
                                    <div class="card mt-3 bg-light" id="poInfoCard" style="display: none;">
                                        <div class="card-body py-2">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <small class="text-muted">Vendor:</small>
                                                    <div class="fw-semibold" id="infoVendor">-</div>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted">Tanggal PO:</small>
                                                    <div class="fw-semibold" id="infoTanggal">-</div>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted">Total PO:</small>
                                                    <div class="fw-semibold text-success" id="infoTotal">-</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <!-- Items Section -->
                                <div id="itemsSection" style="display: none;">
                                    <h5 class="mb-3">
                                        <i class="fas fa-boxes me-2"></i>Detail Barang
                                        <span class="badge bg-success ms-2" id="itemsCount">0 items</span>
                                    </h5>

                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Petunjuk:</strong> Masukkan jumlah barang yang benar-benar diterima. Sistem akan memvalidasi berdasarkan sisa stok yang tersedia.
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-hover" id="itemsTable">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th width="5%">#</th>
                                                    <th>Nama Barang</th>
                                                    <th width="12%" class="text-center">Pesanan</th>
                                                    <th width="12%" class="text-center">Sudah Diterima</th>
                                                    <th width="12%" class="text-center">Sisa</th>
                                                    <th width="15%" class="text-center">Input Terima</th>
                                                    <th width="10%" class="text-center">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody id="itemsBody">
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted py-4">
                                                        <div class="empty-state">
                                                            <i class="fas fa-box-open fa-2x mb-3"></i>
                                                            <p>Silakan pilih PO dan klik "Load Barang"</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Summary -->
                                    <div class="card bg-light mt-3" id="summaryCard" style="display: none;">
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-md-3">
                                                    <div class="fw-bold text-primary" id="totalItems">0</div>
                                                    <small class="text-muted">Total Items</small>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="fw-bold text-success" id="totalQty">0</div>
                                                    <small class="text-muted">Qty Diterima</small>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="fw-bold text-warning" id="remainingQty">0</div>
                                                    <small class="text-muted">Sisa Qty</small>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="fw-bold text-info" id="completion">0%</div>
                                                    <small class="text-muted">Progress</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card sticky-top" style="top: 100px;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-play-circle me-2"></i>Aksi Penerimaan
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-clock me-2"></i>
                                    <strong>Menunggu Input</strong>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Progress</label>
                                <div class="progress mb-2" style="height: 8px;">
                                    <div class="progress-bar bg-success" role="progressbar" id="progressBar" style="width: 0%"></div>
                                </div>
                                <small class="text-muted" id="progressText">Lengkapi form penerimaan</small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" form="formPenerimaan" class="btn btn-success btn-lg" id="submitBtn" disabled>
                                    <i class="fas fa-check-circle me-2"></i>Proses Penerimaan
                                </button>
                                <a href="index.php?page=penerimaan" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>Batalkan
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header bg-info text-white">
                            <h6 class="card-title mb-0">
                                <i class="fas fa-lightbulb me-2"></i>Panduan
                            </h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Pilih PO dari dropdown
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Klik "Load Barang" untuk memuat items
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Input jumlah yang diterima
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Pastikan jumlah tidak melebihi sisa
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Klik "Proses Penerimaan" untuk menyimpan
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="success-icon mb-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h5>Penerimaan Berhasil!</h5>
                <p class="text-muted mb-3">Barang telah berhasil diterima dan stok diperbarui</p>
                <div class="d-grid gap-2">
                    <a href="index.php?page=penerimaan" class="btn btn-success">Lihat Riwayat</a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Input Lagi</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.steps {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 400px;
    margin: 0 auto;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    position: relative;
}

.step:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 20px;
    right: -50%;
    width: 100%;
    height: 2px;
    background-color: #dee2e6;
    z-index: 1;
}

.step.completed:not(:last-child)::after {
    background-color: #198754;
}

.step-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #dee2e6;
    color: #6c757d;
    margin-bottom: 0.5rem;
    position: relative;
    z-index: 2;
}

.step.completed .step-icon {
    background-color: #198754;
    color: white;
}

.step.active .step-icon {
    background-color: #0d6efd;
    color: white;
    box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.2);
}

.step-label {
    font-size: 0.875rem;
    font-weight: 500;
    text-align: center;
}

.success-icon {
    font-size: 3rem;
    color: #198754;
}

.sticky-top {
    position: sticky;
    z-index: 1020;
}

.empty-state {
    padding: 1rem;
}

.quantity-input {
    max-width: 100px;
    margin: 0 auto;
}

.status-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

/* Responsive */
@media (max-width: 768px) {
    .steps {
        max-width: 100%;
    }
    
    .step:not(:last-child)::after {
        right: -40%;
    }
    
    .step-label {
        font-size: 0.75rem;
    }
}
</style>

<script>
let currentItems = [];

// Initialize PO info display
document.getElementById('selectPengadaan').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const poInfoCard = document.getElementById('poInfoCard');
    
    if (selectedOption.value) {
        const vendor = selectedOption.getAttribute('data-vendor');
        const tanggal = selectedOption.getAttribute('data-tanggal');
        const total = selectedOption.getAttribute('data-total');
        
        document.getElementById('infoVendor').textContent = vendor;
        document.getElementById('infoTanggal').textContent = tanggal;
        document.getElementById('infoTotal').textContent = 'Rp ' + numberFormat(total);
        poInfoCard.style.display = 'block';
        
        // Enable load button
        document.getElementById('loadBtn').disabled = false;
    } else {
        poInfoCard.style.display = 'none';
        document.getElementById('loadBtn').disabled = true;
    }
});

function loadItems() {
    const id = document.getElementById('selectPengadaan').value;
    const tbody = document.getElementById('itemsBody');
    const itemsSection = document.getElementById('itemsSection');
    const loadBtn = document.getElementById('loadBtn');
    
    if(!id) {
        showAlert('Pilih PO terlebih dahulu!', 'warning');
        return;
    }

    // Show loading state
    tbody.innerHTML = `
        <tr>
            <td colspan="7" class="text-center py-4">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="spinner-border text-success me-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div>Memuat data barang...</div>
                </div>
            </td>
        </tr>
    `;
    
    loadBtn.disabled = true;
    loadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Loading...';

    fetch('index.php?page=penerimaan&action=get_items_json&idpengadaan=' + id)
        .then(res => {
            if (!res.ok) {
                throw new Error('Network response was not ok');
            }
            return res.text();
        })
        .then(text => {
            try {
                const data = JSON.parse(text);
                currentItems = data;
                
                tbody.innerHTML = '';
                
                if(data.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Tidak ada barang dalam pengadaan ini
                            </td>
                        </tr>
                    `;
                    itemsSection.style.display = 'block';
                    return;
                }

                data.forEach((item, index) => {
                    const progress = item.sudah_diterima > 0 ? 
                        Math.round((item.sudah_diterima / item.jumlah_awal) * 100) : 0;
                    
                    tbody.innerHTML += `
                        <tr>
                            <td class="text-center">${index + 1}</td>
                            <td>
                                <div class="fw-semibold">${item.nama}</div>
                                <input type="hidden" name="idbarang[]" value="${item.idbarang}">
                                <input type="hidden" name="harga_satuan[]" value="${item.harga_satuan}">
                            </td>
                            <td class="text-center bg-light">${numberFormat(item.jumlah_awal)}</td>
                            <td class="text-center bg-light text-success">${numberFormat(item.sudah_diterima)}</td>
                            <td class="text-center fw-bold text-primary">${numberFormat(item.jumlah_sisa)}</td>
                            <td class="text-center">
                                <div class="quantity-input">
                                    <input type="number" name="jumlah_terima[]" 
                                           class="form-control form-control-sm text-center" 
                                           min="0" max="${item.jumlah_sisa}" 
                                           value="0" 
                                           required
                                           onchange="validateQty(this, ${item.jumlah_sisa}, ${index})"
                                           oninput="updateSummary()">
                                </div>
                            </td>
                            <td class="text-center">
                                ${getStatusBadge(progress, item.jumlah_sisa)}
                            </td>
                        </tr>
                    `;
                });

                itemsSection.style.display = 'block';
                document.getElementById('itemsCount').textContent = data.length + ' items';
                updateSummary();
                showAlert('Data barang berhasil dimuat!', 'success');
                
            } catch (e) {
                console.error("Error parsing JSON:", e);
                console.log("Server Response:", text);
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center text-danger py-4">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Error memuat data. Silakan coba lagi.
                        </td>
                    </tr>
                `;
                showAlert('Gagal memuat data barang!', 'danger');
            }
        })
        .catch(error => {
            console.error("Fetch Error:", error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-danger py-4">
                        <i class="fas fa-unlink me-2"></i>
                        Koneksi gagal. Periksa koneksi internet Anda.
                    </td>
                </tr>
            `;
            showAlert('Koneksi gagal!', 'danger');
        })
        .finally(() => {
            loadBtn.disabled = false;
            loadBtn.innerHTML = '<i class="fas fa-sync-alt me-1"></i>Load Barang';
        });
}

function getStatusBadge(progress, sisa) {
    if (sisa === 0) {
        return '<span class="badge bg-success status-badge"><i class="fas fa-check me-1"></i>Selesai</span>';
    } else if (progress >= 50) {
        return '<span class="badge bg-warning status-badge"><i class="fas fa-spinner me-1"></i>Sebagian</span>';
    } else if (progress > 0) {
        return '<span class="badge bg-info status-badge"><i class="fas fa-play me-1"></i>Proses</span>';
    } else {
        return '<span class="badge bg-secondary status-badge"><i class="fas fa-clock me-1"></i>Belum</span>';
    }
}

function validateQty(input, max, index) {
    const value = parseInt(input.value) || 0;
    
    if (value > max) {
        showAlert(`Jumlah terima tidak boleh melebihi sisa (${max})`, 'warning');
        input.value = max;
        input.classList.add('is-invalid');
    } else if (value < 0) {
        input.value = 0;
        input.classList.add('is-invalid');
    } else {
        input.classList.remove('is-invalid');
        if (value > 0) {
            input.classList.add('is-valid');
        } else {
            input.classList.remove('is-valid');
        }
    }
    
    updateSummary();
}

function updateSummary() {
    const inputs = document.querySelectorAll('input[name="jumlah_terima[]"]');
    let totalItems = 0;
    let totalQty = 0;
    let remainingQty = 0;
    
    inputs.forEach(input => {
        const value = parseInt(input.value) || 0;
        const max = parseInt(input.max) || 0;
        
        if (value > 0) {
            totalItems++;
        }
        totalQty += value;
        remainingQty += (max - value);
    });
    
    // Calculate completion percentage
    const totalMax = Array.from(inputs).reduce((sum, input) => sum + parseInt(input.max || 0), 0);
    const completion = totalMax > 0 ? Math.round((totalQty / totalMax) * 100) : 0;
    
    // Update summary cards
    document.getElementById('totalItems').textContent = totalItems;
    document.getElementById('totalQty').textContent = numberFormat(totalQty);
    document.getElementById('remainingQty').textContent = numberFormat(remainingQty);
    document.getElementById('completion').textContent = completion + '%';
    
    // Update progress bar
    document.getElementById('progressBar').style.width = completion + '%';
    document.getElementById('progressText').textContent = completion + '% complete';
    
    // Show/hide summary card
    const summaryCard = document.getElementById('summaryCard');
    if (totalQty > 0) {
        summaryCard.style.display = 'block';
    } else {
        summaryCard.style.display = 'none';
    }
    
    // Enable/disable submit button
    const submitBtn = document.getElementById('submitBtn');
    if (totalQty > 0) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Proses Penerimaan (' + totalQty + ' items)';
    } else {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Proses Penerimaan';
    }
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

// Form validation
document.getElementById('formPenerimaan').addEventListener('submit', function(e) {
    const totalQty = Array.from(document.querySelectorAll('input[name="jumlah_terima[]"]'))
        .reduce((sum, input) => sum + (parseInt(input.value) || 0), 0);
    
    if (totalQty === 0) {
        showAlert('Masukkan jumlah barang yang diterima!', 'warning');
        e.preventDefault();
        return false;
    }
    
    // Show loading state
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
    
    return true;
});

// Check if form was submitted successfully
<?php if(isset($_SESSION['flash_message']) && $_SESSION['flash_type'] == 'success'): ?>
document.addEventListener('DOMContentLoaded', function() {
    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
    successModal.show();
});
<?php endif; ?>

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Add any initialization code here
});
</script>

<?php require_once 'views/layouts/footer.php'; ?>