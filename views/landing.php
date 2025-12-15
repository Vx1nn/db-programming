<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduInventory - Sistem Manajemen Inventaris Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #64748b;
            --dark: #1e293b;
            --light: #f8fafc;
            --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            overflow-x: hidden;
        }
        
        /* Navigation */
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95) !important;
            transition: all 0.3s ease;
        }
        
        .navbar-scrolled {
            background: rgba(255, 255, 255, 0.98) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        /* Hero Section */
        .hero-section {
            background: var(--gradient);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,1000 1000,0 1000,1000"/></svg>');
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        /* Animated Background Elements */
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1;
        }
        
        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
        
        /* Features Section */
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
        }
        
        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Demo Section */
        .demo-section {
            background: var(--light);
        }
        
        .demo-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .demo-nav {
            background: var(--dark);
            padding: 1rem 2rem;
        }
        
        .demo-window {
            height: 400px;
            background: #f8fafc;
            position: relative;
        }
        
        /* CTA Section */
        .cta-section {
            background: var(--gradient);
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><circle fill="rgba(255,255,255,0.1)" cx="200" cy="200" r="100"/><circle fill="rgba(255,255,255,0.05)" cx="800" cy="800" r="150"/></svg>');
        }
        
        /* Animations */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 1.5s ease;
        }
        
        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Buttons */
        .btn-primary {
            background: var(--primary);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
        }
        
        .btn-outline-light:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#" style="color: var(--primary); font-size: 1.5rem;">
                <i class="fas fa-boxes me-2"></i>EduInventory
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item mx-2"><a class="nav-link fw-medium" href="#fitur">Fitur</a></li>
                    <li class="nav-item mx-2"><a class="nav-link fw-medium" href="#demo">Demo</a></li>
                    <li class="nav-item ms-3">
                        <a href="index.php?page=login" class="btn btn-primary px-4 rounded-pill fw-semibold">Login System</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center text-white">
        <div class="floating-elements">
            <div class="floating-element" style="width: 100px; height: 100px; top: 20%; left: 10%; animation-delay: 0s;"></div>
            <div class="floating-element" style="width: 150px; height: 150px; top: 60%; left: 80%; animation-delay: 2s;"></div>
            <div class="floating-element" style="width: 80px; height: 80px; top: 80%; left: 20%; animation-delay: 4s;"></div>
        </div>
        
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-3 fw-bold mb-4">Revolusi Manajemen Inventaris Anda</h1>
                    <p class="lead mb-4 fs-5">Platform all-in-one untuk mengelola stok, penjualan, dan pengadaan dengan efisiensi maksimal. Dirancang khusus untuk institusi pendidikan modern.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="index.php?page=login" class="btn btn-light btn-lg text-primary fw-bold px-5 rounded-pill shadow">
                            Mulai Sekarang <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <a href="#demo" class="btn btn-outline-light btn-lg px-5 rounded-pill">
                            <i class="fas fa-play me-2"></i>Lihat Demo
                        </a>
                    </div>
                    <div class="mt-5 d-flex align-items-center text-white-50">
                        <div class="d-flex align-items-center me-4">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <small>Gratis 30 Hari</small>
                        </div>
                        <div class="d-flex align-items-center me-4">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <small>Setup Cepat</small>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <small>Support 24/7</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                             alt="Dashboard Preview" class="img-fluid rounded-3 shadow-lg" style="transform: perspective(1000px) rotateY(-10deg);">
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-primary rounded-3" style="transform: perspective(1000px) rotateY(-10deg) translateX(20px) translateY(20px); z-index: -1; opacity: 0.1;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5 fade-in-up">
                <h2 class="display-5 fw-bold mb-3">Fitur Unggulan Platform</h2>
                <p class="lead text-muted">Semua yang Anda butuhkan dalam satu platform terintegrasi</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in-up">
                        <div class="text-primary mb-3">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Real-time Analytics</h4>
                        <p class="text-muted">Pantau pergerakan stok dan analisis penjualan dengan dashboard real-time yang interaktif.</p>
                        <ul class="list-unstyled mt-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Live stock monitoring</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Sales trend analysis</li>
                            <li><i class="fas fa-check text-success me-2"></i>Custom reporting</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in-up">
                        <div class="text-primary mb-3">
                            <i class="fas fa-cash-register fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">POS Terintegrasi</h4>
                        <p class="text-muted">Sistem kasir modern yang terhubung langsung dengan inventaris dan akuntansi.</p>
                        <ul class="list-unstyled mt-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Quick transaction processing</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Multiple payment methods</li>
                            <li><i class="fas fa-check text-success me-2"></i>Receipt customization</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in-up">
                        <div class="text-primary mb-3">
                            <i class="fas fa-box fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Analisis Inventaris Komprehensif</h4>
                        <p class="text-muted">Generasi laporan detail untuk evaluasi performa produk dan optimalisasi tingkat persediaan.</p>
                        <ul class="list-unstyled mt-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Laporan stok akurat</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Analisis produk slow-moving</li>
                            <li><i class="fas fa-check text-success me-2"></i>Monitoring nilai persediaan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="demo" class="demo-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="display-5 fw-bold mb-4">Lihat Platform dalam Aksi</h2>
                    <p class="lead text-muted mb-4">Jelajahi antarmuka yang intuitif dan fitur-fitur powerful yang akan mengubah cara Anda mengelola inventaris.</p>
                    
                    <div class="row g-4">
                        <div class="col-12 col-sm-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center p-4">
                                    <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-bolt text-primary fa-2x"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark">High Performance</h5>
                                    <p class="text-muted mb-0 small">Proses data inventaris dalam milidetik untuk efisiensi maksimal</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body text-center p-4">
                                    <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-shield-alt text-primary fa-2x"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark">Maximum Security</h5>
                                    <p class="text-muted mb-0 small">Enkripsi end-to-end untuk melindungi data bisnis Anda</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="demo-container">
                        <div class="demo-nav">
                            <div class="d-flex">
                                <div class="bg-danger rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                <div class="bg-warning rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                <div class="bg-success rounded-circle" style="width: 12px; height: 12px;"></div>
                            </div>
                        </div>
                        <div class="demo-window p-4">
                            <div class="bg-white rounded shadow-sm p-4 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h5 class="fw-bold mb-0">Dashboard Overview</h5>
                                    <span class="badge bg-primary">Live</span>
                                </div>
                                <div class="row mb-4">
                                    <div class="col-4">
                                        <div class="border rounded p-3 text-center">
                                            <div class="text-primary fw-bold fs-4">∞</div>
                                            <small class="text-muted">Total Items</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded p-3 text-center">
                                            <div class="text-success fw-bold fs-4">∞</div>
                                            <small class="text-muted">Low Stock</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded p-3 text-center">
                                            <div class="text-warning fw-bold fs-4">∞</div>
                                            <small class="text-muted">Out of Stock</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="progress mb-2" style="height: 8px;">
                                    <div class="progress-bar bg-success" style="width: 75%"></div>
                                </div>
                                <small class="text-muted">Inventory Health: ∞% Optimal</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-boxes me-2"></i>EduInventory</h5>
                    <p class="text-white-50">Platform manajemen inventaris modern untuk institusi pendidikan.</p>
                </div>
                <div class="col-lg-2 col-6 mb-4">
                    <h6 class="fw-bold">Product</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white-50 text-decoration-none">Features</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Pricing</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">API</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-6 mb-4">
                    <h6 class="fw-bold">Company</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white-50 text-decoration-none">About</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Blog</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Careers</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-6 mb-4">
                    <h6 class="fw-bold">Support</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white-50 text-decoration-none">Help Center</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Contact</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Status</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center text-white-50">
                <small>&copy; 2025 EduInventory System. All Rights Reserved.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        });

        document.querySelectorAll('.fade-in-up').forEach((element) => {
            observer.observe(element);
        });
    </script>
</body>
</html>