<?php require_once 'views/layouts/header.php';?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
            <?php 
            // Tampilkan Flash Message jika ada
            if(isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['flash_type']; ?> alert-dismissible fade show">
                    <?php 
                        echo $_SESSION['flash_message']; 
                        unset($_SESSION['flash_message']);
                        unset($_SESSION['flash_type']);
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h2 class="h3">Dashboard Overview</h2>
                <div class="btn-group">
                    <span class="badge bg-primary fs-6">
                        <i class="fas fa-user me-1"></i>
                        <?php echo $_SESSION['user_session']['username']; ?>
                    </span>
                </div>
            </div>

            <!-- Welcome Card -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card bg-gradient-primary text-white">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h4 class="card-title">
                                        <i class="fas fa-gem me-2"></i>Selamat Datang di Sistem Inventaris & POS
                                    </h4>
                                    <p class="card-text mb-0">
                                        Halo, <strong><?php echo $_SESSION['user_session']['nama_lengkap'] ?? $_SESSION['user_session']['username']; ?></strong>! 
                                        Anda login sebagai <strong><?php echo $_SESSION['user_session']['nama_role']; ?></strong>.
                                    </p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <i class="fas fa-chart-line fa-4x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Master Cards -->
            <div class="row">
                <!-- Barang -->
                <div class="col-xl-2 col-md-4 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Barang
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo $countBarang ?? '0'; ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-box fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <a href="index.php?page=barang" class="stretched-link"></a>
                        </div>
                    </div>
                </div>

                <!-- Vendor -->
                <div class="col-xl-2 col-md-4 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Vendor
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo $countVendor ?? '0'; ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-truck fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <a href="index.php?page=vendor" class="stretched-link"></a>
                        </div>
                    </div>
                </div>

                <!-- User -->
                <div class="col-xl-2 col-md-4 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Total User
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo $countUser ?? '0'; ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <a href="index.php?page=user" class="stretched-link"></a>
                        </div>
                    </div>
                </div>

                <!-- Satuan -->
                <div class="col-xl-2 col-md-4 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Total Satuan
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo $countSatuan ?? '0'; ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-balance-scale fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <a href="index.php?page=satuan" class="stretched-link"></a>
                        </div>
                    </div>
                </div>

                <!-- Role -->
                <div class="col-xl-2 col-md-4 mb-4">
                    <div class="card border-left-danger shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                        Total Role
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo $countRole ?? '0'; ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-tag fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <a href="index.php?page=role" class="stretched-link"></a>
                        </div>
                    </div>
                </div>

                <!-- Margin -->
                <div class="col-xl-2 col-md-4 mb-4">
                    <div class="card border-left-secondary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                        Total Margin
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo $countMargin ?? '0'; ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <a href="index.php?page=margin" class="stretched-link"></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaksi & Laporan Section -->
            <div class="row">
                <!-- Transaksi Stats -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-exchange-alt me-2"></i>Statistik Transaksi Hari Ini
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <i class="fas fa-shopping-cart text-primary me-2"></i>
                                    <span>Pengadaan</span>
                                </div>
                                <span class="badge bg-primary" id="todayPengadaan">52</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <span>Penerimaan</span>
                                </div>
                                <span class="badge bg-success" id="todayPenerimaan">50</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <i class="fas fa-cash-register text-info me-2"></i>
                                    <span>Penjualan</span>
                                </div>
                                <span class="badge bg-info" id="todayPenjualan">45</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-money-bill-wave text-warning me-2"></i>
                                    <span>Total Omset</span>
                                </div>
                                <span class="badge bg-warning" id="todayOmset">Rp 10Jt+</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stok Alert -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow border-warning">
                        <div class="card-header bg-warning text-dark py-3">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-exclamation-triangle me-2"></i>Stok Menipis
                            </h6>
                        </div>
                        <div class="card-body">
                            <div id="stokAlertList">
                                <div class="text-center text-muted">
                                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                                    <p>Semua stok aman</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Report -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-chart-pie me-2"></i>Laporan Cepat
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <a href="index.php?page=laporan_stok" class="btn btn-outline-primary w-100 text-start">
                                    <i class="fas fa-boxes me-2"></i>Laporan Stok
                                </a>
                            </div>
                            <div class="mb-3">
                                <a href="#" class="btn btn-outline-success w-100 text-start" id="btnLaporanPenjualan">
                                    <i class="fas fa-chart-line me-2"></i>Laporan Penjualan
                                </a>
                            </div>
                            <div class="mb-3">
                                <a href="#" class="btn btn-outline-info w-100 text-start" id="btnLaporanPengadaan">
                                    <i class="fas fa-shopping-cart me-2"></i>Laporan Pengadaan
                                </a>
                            </div>
                            <div class="mb-0">
                                <a href="#" class="btn btn-outline-warning w-100 text-start" id="btnLaporanKeuangan">
                                    <i class="fas fa-money-bill me-2"></i>Laporan Keuangan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="row">
                <!-- Penjualan Chart -->
                <div class="col-lg-8 mb-4">
                    <div class="card shadow">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-chart-bar me-2"></i>Grafik Penjualan 7 Hari Terakhir
                            </h6>
                        </div>
                        <div class="card-body">
                            <canvas id="salesChart" height="120"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Top Products -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-star me-2"></i>Produk Terlaris
                            </h6>
                        </div>
                        <div class="card-body">
                            <div id="topProductsList">
                                <div class="text-center text-muted">
                                    <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                    <p>Loading data...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & System Info -->
            <div class="row">
                <!-- Quick Actions -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-bolt me-2"></i>Quick Actions
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <a href="index.php?page=pengadaan&action=create" class="btn btn-outline-primary w-100 text-start">
                                        <i class="fas fa-plus me-2"></i>Pengadaan Baru
                                    </a>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <a href="index.php?page=penjualan&action=create" class="btn btn-outline-success w-100 text-start">
                                        <i class="fas fa-cash-register me-2"></i>Transaksi Penjualan
                                    </a>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <a href="index.php?page=barang" class="btn btn-outline-info w-100 text-start">
                                        <i class="fas fa-box me-2"></i>Kelola Barang
                                    </a>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <a href="index.php?page=laporan_stok" class="btn btn-outline-warning w-100 text-start">
                                        <i class="fas fa-chart-bar me-2"></i>Laporan Stok
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Info -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-info-circle me-2"></i>System Information
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <small class="text-muted">Login Time:</small>
                                <div class="fw-bold"><?php echo date('d M Y H:i:s'); ?></div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted">Role:</small>
                                <div class="fw-bold"><?php echo $_SESSION['user_session']['nama_role']; ?></div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted">Server Time:</small>
                                <div class="fw-bold" id="serverTime">Loading...</div>
                            </div>
                            <div class="mb-0">
                                <small class="text-muted">Total Transaksi Bulan Ini:</small>
                                <div class="fw-bold" id="monthlyTransactions">1000+</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Update server time every second
    function updateServerTime() {
        const now = new Date();
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        };
        document.getElementById('serverTime').textContent = now.toLocaleDateString('id-ID', options);
    }
    
    setInterval(updateServerTime, 1000);
    updateServerTime();

    // Auto close alert
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.classList.remove('show');
                setTimeout(() => alert.remove(), 150);
            }, 5000);
        }

        // Load dashboard data
        loadDashboardData();
        initSalesChart();
    });

    // Load dashboard data via AJAX
    async function loadDashboardData() {
        try {
            const response = await fetch('index.php?page=dashboard&action=ajax_data');
            const data = await response.json();
            
            // Update transaction stats
            document.getElementById('todayPengadaan').textContent = data.today_pengadaan || 0;
            document.getElementById('todayPenerimaan').textContent = data.today_penerimaan || 0;
            document.getElementById('todayPenjualan').textContent = data.today_penjualan || 0;
            document.getElementById('todayOmset').textContent = formatCurrency(data.today_omset || 0);
            document.getElementById('monthlyTransactions').textContent = data.monthly_transactions || 0;
            
            // Update stock alerts
            updateStockAlerts(data.stock_alerts || []);
            
            // Update top products
            updateTopProducts(data.top_products || []);
            
        } catch (error) {
            console.error('Error loading dashboard data:', error);
        }
    }

    // Format currency
    function formatCurrency(amount) {
        return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Update stock alerts
    function updateStockAlerts(alerts) {
        const container = document.getElementById('stokAlertList');
        
        if (alerts.length === 0) {
            container.innerHTML = `
                <div class="text-center text-muted">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <p>Semua stok aman</p>
                </div>
            `;
            return;
        }

        let html = '';
        alerts.slice(0, 3).forEach(alert => {
            html += `
                <div class="alert alert-warning py-2 mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="fw-bold">${alert.nama}</small>
                        <small class="badge bg-danger">${alert.stok_terakhir}</small>
                    </div>
                </div>
            `;
        });

        if (alerts.length > 3) {
            html += `<small class="text-muted">+${alerts.length - 3} barang lainnya...</small>`;
        }

        container.innerHTML = html;
    }

    // Update top products
    function updateTopProducts(products) {
        const container = document.getElementById('topProductsList');
        
        if (products.length === 0) {
            container.innerHTML = `
                <div class="text-center text-muted">
                    <i class="fas fa-chart-bar fa-2x mb-2"></i>
                    <p>Belum ada data penjualan</p>
                </div>
            `;
            return;
        }

        let html = '';
        products.forEach((product, index) => {
            const medal = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : '📦';
            html += `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center">
                        <span class="me-2">${medal}</span>
                        <small class="fw-bold">${product.nama}</small>
                    </div>
                    <small class="badge bg-primary">${product.total_terjual}</small>
                </div>
            `;
        });

        container.innerHTML = html;
    }

    // Initialize sales chart
    function initSalesChart() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        // Sample data - in real app, this would come from AJAX
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Penjualan',
                    data: [12, 19, 8, 15, 12, 18, 14],
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Report buttons functionality
    document.getElementById('btnLaporanPenjualan').addEventListener('click', function(e) {
        e.preventDefault();
        window.location.href = 'index.php?page=penjualan';
    });

    document.getElementById('btnLaporanPengadaan').addEventListener('click', function(e) {
        e.preventDefault();
        window.location.href = 'index.php?page=pengadaan';
    });

    document.getElementById('btnLaporanKeuangan').addEventListener('click', function(e) {
        e.preventDefault();
        alert('Fitur Laporan Keuangan akan segera hadir!');
    });
</script>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    }
    
    .border-left-primary { border-left: 0.25rem solid #4e73df !important; }
    .border-left-success { border-left: 0.25rem solid #1cc88a !important; }
    .border-left-info { border-left: 0.25rem solid #36b9cc !important; }
    .border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
    .border-left-danger { border-left: 0.25rem solid #e74a3b !important; }
    .border-left-secondary { border-left: 0.25rem solid #858796 !important; }
    
    .card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        border-radius: 0.75rem;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    
    .text-gray-800 { color: #5a5c69 !important; }
    .text-gray-300 { color: #dddfeb !important; }
    .font-weight-bold { font-weight: 700 !important; }
    .text-xs { font-size: 0.7rem; }
    
    .btn {
        border-radius: 0.5rem;
        transition: all 0.2s ease-in-out;
    }
    
    .btn:hover {
        transform: translateY(-1px);
    }
    
    /* Custom badge styles */
    .badge {
        font-size: 0.75em;
        border-radius: 0.5rem;
    }
</style>

<?php require_once 'views/layouts/footer.php'; ?>