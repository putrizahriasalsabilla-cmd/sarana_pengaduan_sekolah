<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet">
    <style>
        /* STYLE YANG SAMA DENGAN FILE SEBELUMNYA UNTUK KONSISTENSI */
        .feedback-table th {
            background-color: #2c3e50 !important;
            color: white;
            font-weight: 600;
            padding: 12px 15px;
            border: none;
        }
        
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            border-radius: 6px;
            font-weight: 500;
            padding: 6px 15px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }
        
        .btn-primary:hover {
            background-color: #0069d9;
            border-color: #0062cc;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        
        .modal-content {
            border-radius: 10px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .modal-header {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            border-radius: 10px 10px 0 0;
            padding: 15px 20px;
        }
        
        .modal-title {
            color: #2c3e50;
            font-weight: 600;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        
        h1, h2, h3, h4 {
            color: #2c3e50;
            font-weight: 600;
        }
        
        /* STYLE KHUSUS DASHBOARD YANG DIPERBAIKI */
        body {
            padding-top: 56px;
            background-color: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .dashboard-container {
            min-height: 100vh;
        }

        /* ===== LAYOUT ===== */
        #layoutSidenav {
            display: flex;
        }

        #layoutSidenav_nav {
            width: 250px;
            position: fixed;
            top: 56px;
            left: 0;
            height: calc(100vh - 56px);
            z-index: 1020;
            transition: all .3s ease;
            box-shadow: 2px 0 15px rgba(0,0,0,0.05);
        }

        #layoutSidenav_content {
            margin-left: 250px;
            width: 100%;
            transition: all .3s ease;
            background-color: #f8f9fc;
            min-height: calc(100vh - 56px);
        }

        .sb-sidenav-toggled #layoutSidenav_nav {
            transform: translateX(-250px);
        }

        .sb-sidenav-toggled #layoutSidenav_content {
            margin-left: 0;
        }

        @media (max-width: 768px) {
            #layoutSidenav_nav {
                transform: translateX(-250px);
            }
            .sb-sidenav-toggled #layoutSidenav_nav {
                transform: translateX(0);
            }
            #layoutSidenav_content {
                margin-left: 0;
            }
        }

        /* ===== DASHBOARD HEADER ===== */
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

        /* ===== DASHBOARD CARDS ===== */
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

        /* ===== STATISTICS SECTION ===== */
        .statistics-section {
            margin-top: 2rem;
            padding: 1.5rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 20px rgba(58,59,69,.08);
        }

        .statistics-title {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #f8f9fa;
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
        }

        .dashboard-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .dashboard-card:nth-child(2) {
            animation-delay: 0.2s;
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
        }

        /* ===== WELCOME MESSAGE ===== */
        .welcome-message {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

        /* ===== FOOTER ===== */
        .dashboard-footer {
            margin-top: 3rem;
            padding: 1.5rem 0;
            border-top: 1px solid #e9ecef;
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>

<body class="dashboard-container">

@include('layouts.navbar')

<div id="layoutSidenav">

    <div id="layoutSidenav_nav">
        @include('layouts.sidebar')
    </div>

    <div id="layoutSidenav_content">
        <div class="container-fluid px-4 mt-4">

            <!-- Welcome Message -->
            <div class="welcome-message">
                <h2>Selamat Datang, Admin!</h2>
                <p>Berikut adalah ringkasan data dan statistik sistem aspirasi siswa.</p>
            </div>

            <div class="row">

                <div class="col-lg-6 mb-4">
                    <div class="card dashboard-card card-primary text-white">
                        <div class="card-body d-flex justify-content-between align-items-center p-4">
                            <div>
                                <h6 class="text-uppercase">Jumlah Siswa</h6>
                                <h2>{{ $jumlahSiswa ?? 0 }}</h2>
                                <small class="opacity-75">Total siswa terdaftar</small>
                            </div>
                            <div class="card-icon d-flex align-items-center justify-content-center">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card dashboard-card card-success text-white">
                        <div class="card-body d-flex justify-content-between align-items-center p-4">
                            <div>
                                <h6 class="text-uppercase">Jumlah Aspirasi</h6>
                                <h2>{{ $jumlahAspirasi ?? 0 }}</h2>
                                <small class="opacity-75">Total aspirasi yang masuk</small>
                            </div>
                            <div class="card-icon d-flex align-items-center justify-content-center">
                                <i class="fas fa-comment-dots fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Statistics Section - DIPERBAIKI UNTUK AMBIL DATA DARI TABEL ASPIRASI -->
            <div class="statistics-section">
                <h4 class="statistics-title">Statistik Sistem</h4>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center p-3 bg-light rounded">
                            <div class="me-3">
                                <i class="fas fa-clock text-warning fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Aspirasi Menunggu</h6>
                                <h4 class="mb-0">{{ $aspirasiMenunggu ?? $aspirasi->where('status', 'menunggu')->count() ?? 0 }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center p-3 bg-light rounded">
                            <div class="me-3">
                                <i class="fas fa-spinner text-primary fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Sedang Diproses</h6>
                                <h4 class="mb-0">{{ $aspirasiDiproses ?? $aspirasi->where('status', 'diproses')->count() ?? 0 }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center p-3 bg-light rounded">
                            <div class="me-3">
                                <i class="fas fa-check-circle text-success fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Telah Selesai</h6>
                                <h4 class="mb-0">{{ $aspirasiSelesai ?? $aspirasi->where('status', 'selesai')->count() ?? 0 }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tambahan untuk aspirasi ditolak jika ada -->
                @if(isset($aspirasiDitolak) || $aspirasi->where('status', 'ditolak')->count() > 0)
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center p-3 bg-light rounded">
                            <div class="me-3">
                                <i class="fas fa-times-circle text-danger fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Aspirasi Ditolak</h6>
                                <h4 class="mb-0">{{ $aspirasiDitolak ?? $aspirasi->where('status', 'ditolak')->count() ?? 0 }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

        </div>

        @include('layouts.footer')
    </div>
</div>

<!-- Bootstrap JS -->
<script src="{{ asset('assets/js/scripts.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tambahkan animasi tambahan jika diperlukan
    const cards = document.querySelectorAll('.dashboard-card');
    
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>

</body>
</html>