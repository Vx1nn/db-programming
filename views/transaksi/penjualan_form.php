<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h3 mb-1">Point of Sale (POS)</h2>
                    <p class="text-muted mb-0">Sistem kasir untuk transaksi penjualan cepat</p>
                </div>
                <div class="btn-group">
                    <a href="index.php?page=penjualan" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                    <button type="button" class="btn btn-outline-info" onclick="clearCart()">
                        <i class="fas fa-broom me-1"></i>Bersihkan
                    </button>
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

            <div class="row">
                <!-- Product Selection Panel -->
                <div class="col-lg-5">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-search me-2"></i>Pencarian & Input Barang
                            </h5>
                        </div>
                        <div class="card-body">

                            <!-- Product Selection -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Pilih Barang <span class="text-danger">*</span></label>
                                <select id="selectBarang" class="form-select" onchange="checkStok()">
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach($stok_list as $s): ?>
                                        <option value="<?= $s['idbarang'] ?>" 
                                                data-stok="<?= $s['stok_terakhir'] ?>"
                                                data-nama="<?= $s['nama'] ?>"
                                                data-harga="<?= $s['harga_jual'] ?>"
                                                data-satuan="<?= $s['nama_satuan'] ?>"
                                                data-jenis="<?= $s['jenis'] ?>"
                                                class="product-option"
                                                <?= ($s['stok_terakhir'] <= 0) ? 'disabled' : '' ?>>
                                            <?= $s['nama'] ?> | Stok: <?= $s['stok_terakhir'] ?> | Rp <?= number_format($s['harga_jual'], 0, ',', '.') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Product Info Card -->
                            <div class="card bg-light mb-3" id="productInfoCard" style="display: none;">
                                <div class="card-body py-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <h6 class="fw-bold mb-1" id="productName">-</h6>
                                            <small class="text-muted" id="productCategory">-</small>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="fw-bold text-success" id="productPrice">-</div>
                                            <small class="text-muted" id="productStock">Stok: -</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Quantity Input -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Jumlah Pembelian</label>
                                <div class="input-group input-group-lg">
                                    <input type="number" id="inputJumlah" class="form-control text-center" min="1" value="1" onchange="validateQty()">
                                </div>
                                <div class="form-text text-center" id="maxQtyInfo">Maksimum: <span id="maxQty">0</span> unit</div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2">
                                <button class="btn btn-warning btn-lg" onclick="addToCart()" id="addToCartBtn">
                                    <i class="fas fa-cart-plus me-2"></i>Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="card mt-4">
                        <div class="card-header bg-info text-white">
                            <h6 class="card-title mb-0">
                                <i class="fas fa-chart-pie me-2"></i>Statistik
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="fw-bold text-primary" id="totalItemsStat">0</div>
                                    <small class="text-muted">Items</small>
                                </div>
                                <div class="col-6">
                                    <div class="fw-bold text-success" id="totalQtyStat">0</div>
                                    <small class="text-muted">Qty</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cart & Payment Panel -->
                <div class="col-lg-7">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja
                                <span class="badge bg-light text-dark ms-2" id="cartCount">0 items</span>
                            </h5>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <!-- Cart Items -->
                            <div class="table-responsive flex-grow-1">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th width="5%">#</th>
                                            <th>Barang</th>
                                            <th width="15%" class="text-center">Qty</th>
                                            <th width="20%" class="text-end">Harga</th>
                                            <th width="20%" class="text-end">Subtotal</th>
                                            <th width="10%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="cartBody">
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-5">
                                                <div class="empty-cart">
                                                    <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                                                    <p>Keranjang belanja kosong</p>
                                                    <small class="text-muted">Tambahkan barang dari panel kiri</small>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="card bg-light mt-3" id="paymentSummary" style="display: none;">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="fw-bold">Subtotal:</div>
                                            <div class="fw-bold">PPN (10%):</div>
                                            <div class="fw-bold fs-5 text-success">Grand Total:</div>
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <div id="summarySubtotal">Rp 0</div>
                                            <div id="summaryPpn">Rp 0</div>
                                            <div class="fw-bold fs-5 text-success" id="summaryTotal">Rp 0</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <form action="index.php?page=penjualan&action=save" method="POST" class="mt-3" id="paymentForm">
                                <input type="hidden" name="items_json" id="items_json">
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg" id="payButton" disabled>
                                        <i class="fas fa-money-bill-wave me-2"></i>Proses Pembayaran
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" onclick="clearCart()">
                                        <i class="fas fa-trash me-2"></i>Kosongkan Keranjang
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="success-icon mb-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h5>Transaksi Berhasil!</h5>
                <p class="text-muted mb-3">Pembayaran telah diproses</p>
                <div class="d-grid gap-2">
                    <a href="index.php?page=penjualan" class="btn btn-success">Lihat Riwayat</a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" onclick="clearCart()">
                        Transaksi Baru
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.product-option:disabled {
    color: #dc3545;
    background-color: #f8d7da;
}

.empty-cart {
    padding: 2rem 1rem;
}

.success-icon {
    font-size: 3rem;
    color: #198754;
}

.quantity-btn {
    width: 45px;
}

.cart-item-actions {
    white-space: nowrap;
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
    .input-group-lg .btn {
        padding: 0.5rem 0.75rem;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
}
</style>

<script>
let cart = [];
const PPN_RATE = 0.10; // 10%

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Enter key for quick add
    document.getElementById('inputJumlah').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            quickAdd();
        }
    });

    // Product search functionality
    document.getElementById('searchProduct').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const options = document.querySelectorAll('.product-option');
        
        options.forEach(option => {
            const text = option.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                option.style.display = '';
            } else {
                option.style.display = 'none';
            }
        });
    });

    // Initialize add to cart button state
    updateAddToCartButton();
});

function checkStok() {
    const select = document.getElementById('selectBarang');
    const option = select.options[select.selectedIndex];
    const productInfoCard = document.getElementById('productInfoCard');
    
    if (option.value) {
        const stok = parseInt(option.getAttribute('data-stok'));
        const harga = parseFloat(option.getAttribute('data-harga'));
        const nama = option.getAttribute('data-nama');
        const satuan = option.getAttribute('data-satuan');
        const jenis = option.getAttribute('data-jenis');
        
        // Update product info card
        document.getElementById('productName').textContent = nama;
        document.getElementById('productCategory').textContent = `${jenis} • ${satuan}`;
        document.getElementById('productPrice').textContent = 'Rp ' + numberFormat(harga);
        document.getElementById('productStock').textContent = `Stok: ${stok}`;
        document.getElementById('maxQty').textContent = stok;
        
        // Update stock color
        const stockElement = document.getElementById('productStock');
        if (stok > 10) {
            stockElement.className = 'text-success';
        } else if (stok > 0) {
            stockElement.className = 'text-warning';
        } else {
            stockElement.className = 'text-danger';
        }
        
        productInfoCard.style.display = 'block';
        updateAddToCartButton();
    } else {
        productInfoCard.style.display = 'none';
        updateAddToCartButton();
    }
    
    validateQty();
}

function validateQty() {
    const select = document.getElementById('selectBarang');
    const option = select.options[select.selectedIndex];
    const jumlahInput = document.getElementById('inputJumlah');
    const maxQtyInfo = document.getElementById('maxQtyInfo');
    
    if (option.value) {
        const stok = parseInt(option.getAttribute('data-stok'));
        const currentQty = parseInt(jumlahInput.value) || 0;
        
        if (currentQty > stok) {
            jumlahInput.value = stok;
            showAlert(`Jumlah melebihi stok tersedia! Maksimal: ${stok}`, 'warning');
        }
        
        if (currentQty <= 0) {
            jumlahInput.value = 1;
        }
        
        // Update max quantity info
        maxQtyInfo.style.display = 'block';
    } else {
        maxQtyInfo.style.display = 'none';
    }
}

function updateAddToCartButton() {
    const select = document.getElementById('selectBarang');
    const addToCartBtn = document.getElementById('addToCartBtn');
    
    if (select.value) {
        addToCartBtn.disabled = false;
    } else {
        addToCartBtn.disabled = true;
    }
}

function addToCart() {
    const select = document.getElementById('selectBarang');
    const option = select.options[select.selectedIndex];
    const idbarang = select.value;
    const nama = option.getAttribute('data-nama');
    const stok = parseInt(option.getAttribute('data-stok'));
    const harga = parseFloat(option.getAttribute('data-harga'));
    const jumlah = parseInt(document.getElementById('inputJumlah').value) || 1;
    const satuan = option.getAttribute('data-satuan');

    if (!idbarang) {
        showAlert('Pilih barang terlebih dahulu!', 'warning');
        return;
    }

    if (jumlah <= 0) {
        showAlert('Jumlah harus lebih dari 0!', 'warning');
        return;
    }

    if (jumlah > stok) {
        showAlert(`Stok tidak mencukupi! Stok tersedia: ${stok}`, 'danger');
        return;
    }

    // Check if item already in cart
    const existingIndex = cart.findIndex(item => item.idbarang === idbarang);
    if (existingIndex !== -1) {
        const newTotalQty = cart[existingIndex].jumlah + jumlah;
        if (newTotalQty > stok) {
            showAlert(`Total jumlah melebihi stok tersedia! Stok: ${stok}`, 'danger');
            return;
        }
        cart[existingIndex].jumlah = newTotalQty;
        showAlert(`Jumlah ${nama} diperbarui: ${newTotalQty}`, 'info');
    } else {
        cart.push({ 
            idbarang, 
            nama, 
            jumlah, 
            harga,
            satuan 
        });
        showAlert(`${nama} ditambahkan ke keranjang`, 'success');
    }
    
    renderCart();
    resetProductInput();
}

function quickAdd() {
    addToCart();
    // Keep focus on quantity input for rapid entry
    document.getElementById('inputJumlah').focus();
    document.getElementById('inputJumlah').select();
}

function resetProductInput() {
    document.getElementById('selectBarang').selectedIndex = 0;
    document.getElementById('inputJumlah').value = 1;
    document.getElementById('productInfoCard').style.display = 'none';
    document.getElementById('searchProduct').value = '';
    checkStok();
}

function removeFromCart(index) {
    const itemName = cart[index].nama;
    cart.splice(index, 1);
    renderCart();
    showAlert(`${itemName} dihapus dari keranjang`, 'info');
}

function updateCartItem(index, newQty) {
    if (newQty <= 0) {
        removeFromCart(index);
        return;
    }
    
    // Check stock (simplified - in real scenario would need original stock data)
    cart[index].jumlah = newQty;
    renderCart();
    showAlert('Jumlah diperbarui', 'info');
}

function renderCart() {
    const tbody = document.getElementById('cartBody');
    const paymentSummary = document.getElementById('paymentSummary');
    const payButton = document.getElementById('payButton');
    
    if (cart.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-muted py-5">
                    <div class="empty-cart">
                        <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                        <p>Keranjang belanja kosong</p>
                        <small class="text-muted">Tambahkan barang dari panel kiri</small>
                    </div>
                </td>
            </tr>
        `;
        paymentSummary.style.display = 'none';
        payButton.disabled = true;
        document.getElementById('cartCount').textContent = '0 items';
        updateQuickStats();
        return;
    }

    let html = '';
    let subtotal = 0;
    let totalItems = 0;
    let totalQty = 0;

    cart.forEach((item, index) => {
        const itemSubtotal = item.jumlah * item.harga;
        subtotal += itemSubtotal;
        totalItems++;
        totalQty += item.jumlah;

        html += `
            <tr>
                <td class="text-center">${index + 1}</td>
                <td>
                    <div class="fw-semibold">${item.nama}</div>
                    <small class="text-muted">${item.satuan} • Rp ${numberFormat(item.harga)}</small>
                </td>
                <td class="text-center">
                    <div class="input-group input-group-sm" style="max-width: 120px;">
                        <input type="number" class="form-control text-center" value="${item.jumlah}" 
                            onchange="updateCartItem(${index}, parseInt(this.value) || 1)" min="1">
                    </div>
                </td>
                <td class="text-end">Rp ${numberFormat(item.harga)}</td>
                <td class="text-end fw-bold text-success">Rp ${numberFormat(itemSubtotal)}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${index})"
                            data-bs-toggle="tooltip" title="Hapus dari keranjang">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    // Calculate totals
    const ppn = subtotal * PPN_RATE;
    const grandTotal = subtotal + ppn;

    // Update payment summary
    document.getElementById('summarySubtotal').textContent = 'Rp ' + numberFormat(subtotal);
    document.getElementById('summaryPpn').textContent = 'Rp ' + numberFormat(ppn);
    document.getElementById('summaryTotal').textContent = 'Rp ' + numberFormat(grandTotal);
    
    paymentSummary.style.display = 'block';
    payButton.disabled = false;
    payButton.innerHTML = `<i class="fas fa-money-bill-wave me-2"></i>Bayar Rp ${numberFormat(grandTotal)}`;

    // Update cart count
    document.getElementById('cartCount').textContent = `${totalItems} items`;
    
    // Update quick stats
    updateQuickStats(totalItems, totalQty);

    tbody.innerHTML = html;
    
    // Update hidden input
    document.getElementById('items_json').value = JSON.stringify(cart);
}

function updateQuickStats(items = 0, qty = 0) {
    document.getElementById('totalItemsStat').textContent = items;
    document.getElementById('totalQtyStat').textContent = qty;
}

function clearCart() {
    if (cart.length === 0) return;
    
    if (confirm('Yakin ingin mengosongkan keranjang belanja?')) {
        cart = [];
        renderCart();
        showAlert('Keranjang berhasil dikosongkan', 'info');
    }
}

function clearSearch() {
    document.getElementById('searchProduct').value = '';
    const options = document.querySelectorAll('.product-option');
    options.forEach(option => option.style.display = '');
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
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    if (cart.length === 0) {
        showAlert('Keranjang belanja masih kosong!', 'warning');
        e.preventDefault();
        return false;
    }
    
    // Show loading state
    const payButton = document.getElementById('payButton');
    payButton.disabled = true;
    payButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
    
    return true;
});

// Check if form was submitted successfully
<?php if(isset($_SESSION['flash_message']) && $_SESSION['flash_type'] == 'success'): ?>
document.addEventListener('DOMContentLoaded', function() {
    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
    successModal.show();
});
<?php endif; ?>

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<?php require_once 'views/layouts/footer.php'; ?>