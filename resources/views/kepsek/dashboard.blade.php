<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepsek</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    
    <!-- Styles -->
    <style>
        /* STYLE YANG SAMA DENGAN DASHBOARD ADMIN */
        body {
            padding-top: 56px !important;
            min-height: 100vh;
            background-color: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        #layoutSidenav {
            display: flex;
        }
        
        #layoutSidenav_content {
            flex: 1;
            transition: all 0.3s ease;
            margin-left: 250px;
            background-color: #f8f9fc;
            min-height: calc(100vh - 56px);
        }
        
        .sb-sidenav-toggled #layoutSidenav_content {
            margin-left: 0;
        }
        
        main {
            min-height: calc(100vh - 56px - 60px);
            padding-top: 20px;
        }
        
        /* ===== DASHBOARD STYLE (SAMA DENGAN ADMIN) ===== */
        .dashboard-header {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 3px 20px rgba(58,59,69,.08);
            margin-bottom: 1.5rem;
            border-left: 5px solid #007bff;
        }
        
        .dashboard-header h1 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .dashboard-header p {
            color: #6c757d;
            font-size: 1rem;
            margin-bottom: 0;
        }
        
        .dashboard-card {
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: none;
            overflow: hidden;
            position: relative;
            z-index: 1;
        }
        
        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        
        .card-primary {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            position: relative;
            overflow: hidden;
        }
        
        .card-primary::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            z-index: 0;
        }
        
        .card-success {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            position: relative;
            overflow: hidden;
        }
        
        .card-success::before {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            z-index: 0;
        }
        
        .card-warning {
            background: linear-gradient(135deg, #f39c12 0%, #f1c40f 100%);
            position: relative;
            overflow: hidden;
        }
        
        .card-warning::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -30%;
            width: 150px;
            height: 150px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            z-index: 0;
        }
        
        .card-danger {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            position: relative;
            overflow: hidden;
        }
        
        .card-danger::before {
            content: '';
            position: absolute;
            bottom: -30%;
            right: -30%;
            width: 150px;
            height: 150px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            z-index: 0;
        }
        
        .dashboard-card .card-body {
            position: relative;
            z-index: 2;
            padding: 1.5rem;
        }
        
        .dashboard-card h6 {
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
            opacity: 0.9;
            font-weight: 500;
        }
        
        .dashboard-card h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .card-icon {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
        }
        
        .dashboard-card:hover .card-icon {
            transform: scale(1.1);
            background: rgba(255,255,255,.25);
        }
        
        .card-icon i {
            font-size: 2rem;
            opacity: 0.9;
        }
        
        /* ===== WELCOME MESSAGE ===== */
        .welcome-message {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .welcome-message::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><path fill="rgba(255,255,255,0.05)" d="M0,500Q250,400,500,500Q750,600,1000,500L1000,1000L0,1000Z"/></svg>');
            background-size: cover;
            z-index: 0;
        }
        
        .welcome-message h2 {
            position: relative;
            z-index: 1;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .welcome-message p {
            position: relative;
            z-index: 1;
            opacity: 0.9;
            margin-bottom: 0;
        }
        
        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .dashboard-card {
            animation: fadeInUp 0.5s ease forwards;
            opacity: 0;
        }
        
        .dashboard-card:nth-child(1) {
            animation-delay: 0.1s;
        }
        
        .dashboard-card:nth-child(2) {
            animation-delay: 0.2s;
        }
        
        .dashboard-card:nth-child(3) {
            animation-delay: 0.3s;
        }
        
        .dashboard-card:nth-child(4) {
            animation-delay: 0.4s;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .dashboard-card h2 {
                font-size: 2rem;
            }
            
            .card-icon {
                width: 60px;
                height: 60px;
            }
            
            .card-icon i {
                font-size: 1.75rem;
            }
            
            .dashboard-header {
                padding: 1rem;
            }
            
            .dashboard-header h1 {
                font-size: 1.75rem;
            }
            
            #layoutSidenav_content {
                margin-left: 0;
            }
            
            .sb-sidenav-toggled #layoutSidenav_content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    @include('layout.navbar')

    <div id="layoutSidenav">
        @include('layout.sidebar')

        <div id="layoutSidenav_content">
            <main class="p-4">
                <div class="container-fluid">
                    
                    <!-- Welcome Message -->
                    <div class="welcome-message">
                        <h2>Selamat Datang, Kepala Sekolah!</h2>
                        <p>Berikut adalah ringkasan data dan statistik sistem aspirasi sekolah.</p>
                    </div>

                    <!-- Dashboard Cards -->
                    <div class="row">
                        <!-- Card Total Aspirasi -->
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card dashboard-card card-primary text-white">
                                <div class="card-body d-flex justify-content-between align-items-center p-4">
                                    <div>
                                        <h6 class="text-uppercase">TOTAL ASPIRASI</h6>
                                        <h2>{{ $totalAspirasi ?? $aspirasi->count() ?? 0 }}</h2>
                                        <small class="opacity-75">Total aspirasi masuk</small>
                                    </div>
                                    <div class="card-icon d-flex align-items-center justify-content-center">
                                        <i class="fas fa-comment-dots fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Aspirasi Selesai -->
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card dashboard-card card-success text-white">
                                <div class="card-body d-flex justify-content-between align-items-center p-4">
                                    <div>
                                        <h6 class="text-uppercase">ASPIRASI SELESAI</h6>
                                        <h2>{{ $aspirasiSelesai ?? $aspirasi->where('status', 'selesai')->count() ?? 0 }}</h2>
                                        <small class="opacity-75">Telah ditangani</small>
                                    </div>
                                    <div class="card-icon d-flex align-items-center justify-content-center">
                                        <i class="fas fa-check-circle fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Dalam Proses -->
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card dashboard-card card-warning text-white">
                                <div class="card-body d-flex justify-content-between align-items-center p-4">
                                    <div>
                                        <h6 class="text-uppercase">DALAM PROSES</h6>
                                        <h2>{{ $aspirasiProses ?? $aspirasi->where('status', 'diproses')->count() ?? 0 }}</h2>
                                        <small class="opacity-75">Sedang diproses</small>
                                    </div>
                                    <div class="card-icon d-flex align-items-center justify-content-center">
                                        <i class="fas fa-spinner fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Menunggu -->
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card dashboard-card card-danger text-white">
                                <div class="card-body d-flex justify-content-between align-items-center p-4">
                                    <div>
                                        <h6 class="text-uppercase">MENUNGGU</h6>
                                        <h2>{{ $aspirasiMenunggu ?? $aspirasi->where('status', 'menunggu')->count() ?? 0 }}</h2>
                                        <small class="opacity-75">Belum diproses</small>
                                    </div>
                                    <div class="card-icon d-flex align-items-center justify-content-center">
                                        <i class="fas fa-clock fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </main>
            @include('layout.footer')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navbarToggle = document.getElementById('navbarToggle');
            
            if (navbarToggle) {
                navbarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.body.classList.toggle('sb-sidenav-toggled');
                    
                    // Toggle icon
                    const icon = this.querySelector('i');
                    if (document.body.classList.contains('sb-sidenav-toggled')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    } else {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                    
                    // Save to localStorage
                    localStorage.setItem('sidebarToggled', document.body.classList.contains('sb-sidenav-toggled'));
                });
                
                // Initialize from localStorage
                const sidebarToggled = localStorage.getItem('sidebarToggled') === 'true';
                if (sidebarToggled) {
                    document.body.classList.add('sb-sidenav-toggled');
                    navbarToggle.querySelector('i').classList.remove('fa-bars');
                    navbarToggle.querySelector('i').classList.add('fa-times');
                }
            }
            
            // Initialize Bootstrap dropdowns
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });
            
            // Handle mobile sidebar
            function handleMobile() {
                if (window.innerWidth < 768) {
                    if (!localStorage.getItem('mobileInitialized')) {
                        document.body.classList.add('sb-sidenav-toggled');
                        if (navbarToggle) {
                            navbarToggle.querySelector('i').classList.remove('fa-bars');
                            navbarToggle.querySelector('i').classList.add('fa-times');
                        }
                        localStorage.setItem('mobileInitialized', 'true');
                    }
                } else {
                    localStorage.removeItem('mobileInitialized');
                }
            }
            
            handleMobile();
            window.addEventListener('resize', handleMobile);
            
            // Animate dashboard cards
            const cards = document.querySelectorAll('.dashboard-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>