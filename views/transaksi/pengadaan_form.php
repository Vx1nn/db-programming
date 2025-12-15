<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
            <!-- Header dengan Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?page=pengadaan" class="text-decoration-none">
                        <i class="fas fa-shopping-cart me-1"></i>Pengadaan
                    </a></li>
                    <li class="breadcrumb-item active">Buat Pengadaan Baru</li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h3 mb-1">Buat Purchase Order Baru</h2>
                    <p class="text-muted mb-0">Buat purchase order untuk pengadaan barang dari vendor</p>
                </div>
                <div class="btn-group">
                    <a href="index.php?page=pengadaan" class="btn btn-outline-secondary">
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
                            <div class="step-label">Informasi PO</div>
                        </div>
                        <div class="step active">
                            <div class="step-icon">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <div class="step-label">Pilih Barang</div>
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
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-file-invoice me-2"></i>Informasi Purchase Order
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="index.php?page=pengadaan&action=save" method="POST" id="formPengadaan">
                                <input type="hidden" name="items_json" id="items_json" value="[]">

                                <!-- Vendor Selection -->
                                <div class="row mb-4">
                                    <div class="col-md-8">
                                        <label class="form-label fw-bold">Pilih Vendor <span class="text-danger">*</span></label>
                                        <select name="idvendor" class="form-select form-select-lg" required id="vendorSelect">
                                            <option value="">-- Pilih Vendor --</option>
                                            <?php foreach($vendors as $v): ?>
                                                <option value="<?= $v['idvendor'] ?>" 
                                                        data-info="<?= htmlspecialchars($v['alamat'] ?? 'Tidak ada alamat') ?>">
                                                    <?= $v['nama_vendor'] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="form-text" id="vendorInfo">Pilih vendor untuk menampilkan informasi</div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Tanggal PO</label>
                                        <input type="text" class="form-control form-control-lg" 
                                               value="<?= date('d/m/Y') ?>" readonly 
                                               style="background-color: #f8f9fa;">
                                        <div class="form-text">Otomatis di-generate oleh sistem</div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <!-- Item Selection -->
                                <h5 class="mb-3">
                                    <i class="fas fa-boxes me-2"></i>Pilih Barang
                                    <span class="badge bg-primary ms-2" id="itemCount">0 item</span>
                                </h5>

                                <!-- Quick Add Section -->
                                <div class="card bg-light border-0 mb-4">
                                    <div class="card-body">
                                        <div class="row g-3 align-items-end">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Cari Barang</label>
                                                <select id="inputBarang" class="form-select">
                                                    <option value="">-- Pilih barang --</option>
                                                    <?php foreach($barangs as $b): ?>
                                                        <option value="<?= $b['idbarang'] ?>" 
                                                                data-nama="<?= $b['nama'] ?>"
                                                                data-satuan="<?= $b['nama_satuan'] ?>"
                                                                data-harga="<?= number_format($b['harga_satuan'] ?? 0, 0, ',', '.') ?>">
                                                            <?= $b['nama'] ?> - Rp <?= number_format($b['harga_satuan'] ?? 0, 0, ',', '.') ?> (<?= $b['nama_satuan'] ?>)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-semibold">Jumlah</label>
                                                <div class="input-group">
                                                    <input type="number" id="inputJumlah" class="form-control" min="1" value="1">
                                                    <span class="input-group-text" id="itemUnit">pcs</span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <button type="button" class="btn btn-success w-100 h-100" onclick="addItem()" id="addButton">
                                                    <i class="fas fa-plus-circle me-1"></i>Tambah ke List
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <div id="itemPreview" class="text-muted small" style="display: none;">
                                                    <strong>Preview:</strong> <span id="previewText"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Cart Items -->
                                <div class="table-responsive">
                                    <table class="table table-hover" id="cartTable">
                                        <thead class="table-dark">
                                            <tr>
                                                <th width="5%">#</th>
                                                <th>Nama Barang</th>
                                                <th width="15%" class="text-center">Satuan</th>
                                                <th width="15%" class="text-center">Jumlah</th>
                                                <th width="15%" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="cartBody">
                                            <tr id="emptyCart">
                                                <td colspan="5" class="text-center text-muted py-5">
                                                    <div class="empty-cart-state">
                                                        <i class="fas fa-shopping-basket fa-2x mb-3 text-muted"></i>
                                                        <p class="mb-2">Belum ada barang ditambahkan</p>
                                                        <small class="text-muted">Gunakan form di atas untuk menambahkan barang</small>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card sticky-top" style="top: 100px;">
                        <div class="card-header bg-success text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-receipt me-2"></i>Ringkasan PO
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="summary-item">
                                <span>Total Items:</span>
                                <strong id="summaryTotalItems">0</strong>
                            </div>
                            <div class="summary-item">
                                <span>Total Quantity:</span>
                                <strong id="summaryTotalQty">0</strong>
                            </div>
                            <hr>
                            <div class="summary-item text-success">
                                <span class="fw-bold">Status:</span>
                                <strong id="summaryStatus">Draft</strong>
                            </div>
                            
                            <div class="mt-4">
                                <div class="d-grid gap-2">
                                    <button type="submit" form="formPengadaan" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                                        <i class="fas fa-paper-plane me-2"></i>Simpan Purchase Order
                                    </button>
                                    <a href="index.php?page=pengadaan" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i>Batalkan
                                    </a>
                                </div>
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
                                    Pilih vendor terlebih dahulu
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Gunakan pencarian untuk menemukan barang
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Periksa kembali sebelum menyimpan
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    PO dapat diedit sebelum diproses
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
                <h5>PO Berhasil Dibuat!</h5>
                <p class="text-muted mb-3">Purchase order telah berhasil disimpan</p>
                <div class="d-grid gap-2">
                    <a href="index.php?page=pengadaan" class="btn btn-primary">Lihat Daftar PO</a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Buat PO Lagi</button>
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

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid #f8f9fa;
}

.summary-item:last-child {
    border-bottom: none;
}

.empty-cart-state {
    padding: 2rem 1rem;
}

.success-icon {
    font-size: 3rem;
    color: #198754;
}

.sticky-top {
    position: sticky;
    z-index: 1020;
}

/* Custom select styling */
.form-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 16px 12px;
}

/* Hover effects */
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
}

/* Responsive adjustments */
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
// FIXED: Initialize cart properly
let cart = JSON.parse(document.getElementById('items_json').value) || [];

// FIXED: Initialize vendor info
document.getElementById('vendorSelect').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const vendorInfo = selectedOption.getAttribute('data-info');
    document.getElementById('vendorInfo').textContent = vendorInfo || 'Tidak ada informasi tambahan';
});

// FIXED: Initialize item preview dengan event listener yang benar
document.getElementById('inputBarang').addEventListener('change', function() {
    updateItemPreview();
});

// FIXED: Function untuk update preview
function updateItemPreview() {
    const selectedOption = document.getElementById('inputBarang').options[document.getElementById('inputBarang').selectedIndex];
    const preview = document.getElementById('itemPreview');
    const previewText = document.getElementById('previewText');
    const unitSpan = document.getElementById('itemUnit');
    const addButton = document.getElementById('addButton');
    
    if (selectedOption && selectedOption.value) {
        const nama = selectedOption.getAttribute('data-nama');
        const satuan = selectedOption.getAttribute('data-satuan');
        const harga = selectedOption.getAttribute('data-harga');
        
        previewText.innerHTML = `${nama} - Rp ${harga} per ${satuan}`;
        unitSpan.textContent = satuan;
        preview.style.display = 'block';
        
        // Enable add button
        addButton.disabled = false;
    } else {
        preview.style.display = 'none';
        addButton.disabled = true;
    }
}

// FIXED: Enter key support
document.getElementById('inputJumlah').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        addItem();
    }
});

// FIXED: Add item function dengan reset yang benar
function addItem() {
    const select = document.getElementById('inputBarang');
    const selectedOption = select.options[select.selectedIndex];
    const jumlahInput = document.getElementById('inputJumlah');
    const jumlah = jumlahInput.value;
    const idbarang = selectedOption.value;
    const nama = selectedOption.getAttribute('data-nama');
    const satuan = selectedOption.getAttribute('data-satuan');

    if(!idbarang || !jumlah || jumlah <= 0) {
        showAlert('Pilih barang dan jumlah yang valid!', 'warning');
        return;
    }

    // FIXED: Cek duplikat dengan cara yang benar
    const existingIndex = cart.findIndex(item => item.idbarang === idbarang);
    if(existingIndex !== -1) {
        // Update jumlah jika barang sudah ada
        cart[existingIndex].jumlah = parseInt(cart[existingIndex].jumlah) + parseInt(jumlah);
        showAlert(`Jumlah ${nama} diperbarui: ${cart[existingIndex].jumlah}`, 'info');
    } else {
        // Tambah barang baru
        cart.push({ 
            idbarang, 
            nama, 
            jumlah: parseInt(jumlah),
            satuan 
        });
        showAlert(`${nama} berhasil ditambahkan`, 'success');
    }

    renderTable();
    
    // FIXED: Reset input dengan cara yang benar
    resetItemInput();
}

// FIXED: Function untuk reset input
function resetItemInput() {
    const select = document.getElementById('inputBarang');
    const jumlahInput = document.getElementById('inputJumlah');
    
    select.selectedIndex = 0; // Reset ke option pertama (-- Pilih barang --)
    jumlahInput.value = "1";
    document.getElementById('itemPreview').style.display = 'none';
    document.getElementById('addButton').disabled = true;
    
    // Trigger change event untuk update preview
    select.dispatchEvent(new Event('change'));
}

// FIXED: Remove item function
function removeItem(index) {
    if (index >= 0 && index < cart.length) {
        const itemName = cart[index].nama;
        cart.splice(index, 1);
        renderTable();
        showAlert(`${itemName} dihapus dari list`, 'info');
    }
}

// FIXED: Render table dengan penanganan empty state yang benar
function renderTable() {
    const tbody = document.getElementById('cartBody');
    const emptyCart = document.getElementById('emptyCart');
    
    if (cart.length === 0) {
        tbody.innerHTML = `
            <tr id="emptyCart">
                <td colspan="5" class="text-center text-muted py-5">
                    <div class="empty-cart-state">
                        <i class="fas fa-shopping-basket fa-2x mb-3 text-muted"></i>
                        <p class="mb-2">Belum ada barang ditambahkan</p>
                        <small class="text-muted">Gunakan form di atas untuk menambahkan barang</small>
                    </div>
                </td>
            </tr>
        `;
    } else {
        let html = '';
        cart.forEach((item, index) => {
            html += `
                <tr>
                    <td class="text-center">${index + 1}</td>
                    <td>
                        <div class="fw-semibold">${item.nama}</div>
                    </td>
                    <td class="text-center">${item.satuan}</td>
                    <td class="text-center">
                        <span class="badge bg-primary fs-6">${item.jumlah}</span>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeItem(${index})"
                                data-bs-toggle="tooltip" title="Hapus dari list">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
        tbody.innerHTML = html;
    }

    // FIXED: Update hidden input dengan data yang benar
    document.getElementById('items_json').value = JSON.stringify(cart);
    
    // Update summary
    updateSummary();
}

function updateSummary() {
    const totalItems = cart.length;
    const totalQty = cart.reduce((sum, item) => sum + parseInt(item.jumlah), 0);
    
    document.getElementById('itemCount').textContent = `${totalItems} item`;
    document.getElementById('summaryTotalItems').textContent = totalItems;
    document.getElementById('summaryTotalQty').textContent = totalQty;
    
    // FIXED: Update submit button state
    const submitBtn = document.getElementById('submitBtn');
    const vendorSelect = document.getElementById('vendorSelect');
    
    if (totalItems === 0 || !vendorSelect.value) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Lengkapi data terlebih dahulu';
    } else {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Simpan Purchase Order';
    }
}

// FIXED: Juga update summary ketika vendor berubah
document.getElementById('vendorSelect').addEventListener('change', function() {
    updateSummary();
});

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

// FIXED: Form validation yang lebih baik
document.getElementById('formPengadaan').addEventListener('submit', function(e) {
    const vendor = document.getElementById('vendorSelect').value;
    
    if(!vendor) {
        showAlert('Pilih vendor terlebih dahulu!', 'warning');
        e.preventDefault();
        return false;
    }
    
    if(cart.length === 0) {
        showAlert('Tambahkan minimal satu barang!', 'warning');
        e.preventDefault();
        return false;
    }
    
    // Show loading state
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
    
    return true;
});

// FIXED: Initialize tooltips dengan event delegation untuk dynamic elements
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initial render
    renderTable();
    updateSummary();
});

// Check if form was submitted successfully
<?php if(isset($_SESSION['flash_message']) && $_SESSION['flash_type'] == 'success'): ?>
document.addEventListener('DOMContentLoaded', function() {
    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
    successModal.show();
    
    // Clear session flash messages
    fetch('index.php?page=clear_flash', { method: 'POST' });
});
<?php endif; ?>

// FIXED: Clear flash messages function
function clearFlashMessages() {
    // You might want to implement this via AJAX to clear session
    console.log('Clearing flash messages...');
}
</script>

<?php require_once 'views/layouts/footer.php'; ?>