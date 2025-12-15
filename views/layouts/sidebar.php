<div class="col-md-3 col-lg-2 d-md-block bg-white sidebar collapse" style="display: flex; flex-direction: column; height: 100vh;">
    <div class="position-sticky pt-3 flex-grow-1">
        <div class="text-center mb-4">
            <i class="fas fa-boxes fa-2x text-primary"></i>
            <h5 class="mt-2">Inventaris App</h5>
            <small class="text-muted">
                Role: <?php echo $_SESSION['user_session']['nama_role'] ?? 'Guest'; ?>
            </small>
        </div>
        
        <ul class="nav flex-column px-2">
            <!-- Dashboard -->
            <li class="nav-item mb-1">
                <a class="nav-link <?php echo ($page == 'dashboard') ? 'active' : ''; ?>" href="index.php?page=dashboard">
                    <i class="fas fa-home me-2"></i> Dashboard
                </a>
            </li>
            
            <!-- Data Master -->
            <li class="nav-item mb-1 mt-3">
                <small class="text-muted ms-3 text-uppercase" style="font-size: 0.75rem;">Data Master</small>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'barang') ? 'active' : ''; ?>" href="index.php?page=barang">
                    <i class="fas fa-box me-2"></i> Barang
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'margin') ? 'active' : ''; ?>" href="index.php?page=margin">
                    <i class="fas fa-chart-line me-2"></i> Margin
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'vendor') ? 'active' : ''; ?>" href="index.php?page=vendor">
                    <i class="fas fa-truck me-2"></i> Vendor
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'satuan') ? 'active' : ''; ?>" href="index.php?page=satuan">
                    <i class="fas fa-balance-scale me-2"></i> Satuan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'role') ? 'active' : ''; ?>" href="index.php?page=role">
                    <i class="fas fa-user-tag me-2"></i> Role
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'user') ? 'active' : ''; ?>" href="index.php?page=user">
                    <i class="fas fa-user me-2"></i> User
                </a>
            </li>
            
            <!-- Transaksi -->
            <li class="nav-item mb-1 mt-3">
                <small class="text-muted ms-3 text-uppercase" style="font-size: 0.75rem;">Transaksi</small>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'pengadaan') ? 'active' : ''; ?>" href="index.php?page=pengadaan">
                    <i class="fas fa-shopping-cart me-2"></i> Pengadaan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'penerimaan') ? 'active' : ''; ?>" href="index.php?page=penerimaan">
                    <i class="fas fa-check-circle me-2"></i> Penerimaan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'penjualan') ? 'active' : ''; ?>" href="index.php?page=penjualan">
                    <i class="fas fa-cash-register me-2"></i> Penjualan
                </a>
            </li>
            
            <!-- Laporan -->
            <li class="nav-item mb-1 mt-3">
                <small class="text-muted ms-3 text-uppercase" style="font-size: 0.75rem;">Laporan</small>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'laporan_stok') ? 'active' : ''; ?>" href="index.php?page=laporan_stok">
                    <i class="fas fa-chart-bar me-2"></i> Laporan Stok
                </a>
            </li>
        </ul>
    </div>

    <div class="border-top bg-light mt-auto">
        <div class="p-3">
            <div class="d-flex align-items-center mb-2">
                <div class="flex-shrink-0">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="fas fa-user text-white" style="font-size: 0.8rem;"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-2">
                    <small class="fw-bold text-dark d-block" style="font-size: 0.8rem;">
                        <?php echo $_SESSION['user_session']['username'] ?? 'Guest'; ?>
                    </small>
                    <small class="text-muted d-block" style="font-size: 0.7rem;">
                        <?php echo $_SESSION['user_session']['nama_role'] ?? 'Role'; ?>
                    </small>
                </div>
            </div>
            
            <a class="btn btn-outline-danger w-100 btn-sm" href="index.php?action=logout">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </div>
</div>

<style>
.sidebar {
    box-shadow: 2px 0 5px rgba(0,0,0,0.1);
    border-right: 1px solid #dee2e6;
}

.nav-link {
    border-radius: 0.375rem;
    margin-bottom: 0.25rem;
    transition: all 0.2s ease-in-out;
    color: #495057;
    font-weight: 500;
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
}

.nav-link:hover, .nav-link:focus {
    background-color: #e9ecef;
    color: #0d6efd;
    transform: translateX(2px);
}

.nav-link.active {
    background-color: #0d6efd;
    color: white;
    box-shadow: 0 2px 4px rgba(13, 110, 253, 0.2);
}

.dropdown-menu {
    border: none;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    border-radius: 0.5rem;
    margin-left: 0.5rem;
}

.dropdown-item {
    border-radius: 0.375rem;
    margin: 0.125rem;
    font-size: 0.8rem;
    padding: 0.5rem 0.75rem;
}

.dropdown-item.active, .dropdown-item:active {
    background-color: #0d6efd;
    color: white;
}

.dropdown-item:hover {
    background-color: #e9ecef;
    color: #0d6efd;
}

.bg-light {
    background-color: #f8f9fa !important;
}

/* Smooth transitions */
.sidebar {
    transition: all 0.3s ease;
}

/* Responsive adjustments */
@media (max-width: 767.98px) {
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1045;
        width: 280px;
        transform: translateX(-100%);
    }
    
    .sidebar.show {
        transform: translateX(0);
    }
    
    .dropdown-menu {
        position: static !important;
        transform: none !important;
    }
}

/* Improve spacing and readability */
.nav-item small.text-muted {
    letter-spacing: 0.5px;
    font-weight: 600;
}

/* Better visual hierarchy */
.mt-3 {
    margin-top: 1rem !important;
}

/* Dropdown arrow rotation */
.nav-link.dropdown-toggle[aria-expanded="true"]::after {
    transform: rotate(180deg);
}

.nav-link.dropdown-toggle::after {
    transition: transform 0.2s ease-in-out;
}

/* Nested dropdown styling */
.dropdown-menu .dropdown-item {
    padding-left: 1.5rem;
    position: relative;
}

.dropdown-menu .dropdown-item::before {
    content: "";
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 4px;
    background-color: currentColor;
    border-radius: 50%;
    opacity: 0.6;
}
</style>

<script>
// Initialize dropdowns and handle active states
document.addEventListener('DOMContentLoaded', function() {
    // Handle dropdown toggle
    const dropdownToggles = document.querySelectorAll('.nav-link.dropdown-toggle');
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            if (window.innerWidth < 768) {
                e.preventDefault();
                const dropdownMenu = this.nextElementSibling;
                const isShowing = dropdownMenu.classList.contains('show');
                
                // Close all other dropdowns
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('show');
                });
                
                if (!isShowing) {
                    dropdownMenu.classList.add('show');
                }
            }
        });
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.matches('.nav-link.dropdown-toggle') && !e.target.closest('.dropdown-menu')) {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.classList.remove('show');
            });
        }
    });
});
</script>