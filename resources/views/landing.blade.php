<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Si Pena | Sarana Pengaduan Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link href="{{ asset('assets/img/favicon.ico') }}" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body>
<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg bg-white navbar-light py-3 px-lg-5">
    <a href="{{ url('/') }}" class="navbar-brand">
        <h1 class="m-0 text-uppercase text-primary">
            <i class="fa fa-book-reader mr-3"></i>SiPena
        </h1>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarCollapse">
        <div class="navbar-nav mr-4">
            <a href="{{ url('/') }}" class="nav-item nav-link active">Beranda</a>

            @auth
                <a href="{{ route('inputaspirasi.index') }}" class="nav-item nav-link">
                    Aspirasi
                </a>
            @else
                <a href="{{ url('/login') }}" class="nav-item nav-link">
                    Aspirasi
                </a>
            @endauth
        </div>

        @guest
            <a href="{{ url('/login') }}" class="btn btn-primary py-2 px-4">
                Login
            </a>
        @endguest
    </div>
</nav>

<!-- ================= HEADER ================= -->
<div class="jumbotron jumbotron-fluid position-relative overlay-bottom">
    <div class="container text-center my-5 py-5">
        <h1 class="text-white mt-4 mb-4">
            Sarana Pengaduan Sekolah
        </h1>
        <h1 class="text-white display-1 mb-5">
            SMK Maskumambang
        </h1>
        
        <!-- Button Aspirasi -->
        <a href="{{ route('inputaspirasi.index') }}"
            class="btn btn-lg px-5 py-3 mt-3"
            style="
                    background-color: #28a745;
                    border-color: #28a745;
                    font-weight: 600;
                    border-radius: 8px;
                    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                    transition: all 0.3s;
                    color: white;
            "
            onmouseover="this.style.backgroundColor='#218838'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 12px rgba(0,0,0,0.15)';"
            onmouseout="this.style.backgroundColor='#28a745'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                <i class="fas fa-bullhorn me-2"></i>Masukkan Aspirasi
        </a>

        @guest
            <p class="text-white-50 mt-2" style="font-size: 0.9rem;">
                *Silakan login untuk mengirim aspirasi
            </p>
        @endguest
    </div>
</div>
<!-- ================= TENTANG APLIKASI ================= -->
<div class="container my-5">
    <div class="text-center mb-5">
        <span class="badge bg-primary px-3 py-2 mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 30px; font-size: 0.9rem; letter-spacing: 1px;">
            <i class="fas fa-star me-1"></i> WUJUDKAN SEKOLAH IMPIAN
        </span>
        <h2 class="display-5 fw-bold mb-3" style="color: #2c3e50;">
            Tentang SiPena
        </h2>
        <div class="d-flex justify-content-center">
            <div style="width: 80px; height: 4px; background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%); border-radius: 2px;"></div>
        </div>
    </div>
    
    <div class="row g-4 align-items-center">
        <!-- Kolom Kiri: Ilustrasi/Fitur Utama -->
        <div class="col-lg-6">
            <div class="position-relative">
                <!-- Decorative Elements -->
                <div class="position-absolute top-0 start-0 translate-middle" style="z-index: 0;">
                    <div style="width: 150px; height: 150px; background: linear-gradient(135deg, rgba(79, 172, 254, 0.1) 0%, rgba(0, 242, 254, 0.1) 100%); border-radius: 50%;"></div>
                </div>
                
                <div class="position-relative" style="z-index: 1;">
                    <!-- Card Statistik Utama -->
                    <div class="card border-0 shadow-lg mb-4" style="border-radius: 20px; background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                    <i class="fas fa-bullhorn text-white fa-2x"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1" style="color: #2c3e50;">Aman & Terpercaya</h3>
                                    <p class="text-muted mb-0">Setiap aspirasi dijamin kerahasiaannya</p>
                                </div>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <span>Anonim</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <span>Responsif</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <span>Transparan</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <span>Akuntabel</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Fitur Unggulan -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; background: white;">
                                <div class="card-body p-3">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div style="width: 45px; height: 45px; background: rgba(79, 172, 254, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-clock text-primary"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-1">24/7 Akses</h6>
                                            <small class="text-muted">Sampaikan kapan saja</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; background: white;">
                                <div class="card-body p-3">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div style="width: 45px; height: 45px; background: rgba(0, 242, 254, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-chart-line text-info"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-1">Tracking Real-time</h6>
                                            <small class="text-muted">Pantau progres</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Kolom Kanan: Deskripsi & Manfaat -->
        <div class="col-lg-6">
            <div class="ps-lg-4">
                <h3 class="fw-bold mb-4" style="color: #2c3e50;">
                    Solusi Cerdas untuk Sekolah yang Lebih Baik
                </h3>
                
                <p class="text-muted mb-4" style="line-height: 1.8; font-size: 1.05rem;">
                    SiPena (Sarana Pengaduan Sekolah) adalah platform inovatif yang memfasilitasi komunikasi antara siswa, guru, dan pihak sekolah dalam menyampaikan aspirasi, kritik, dan saran membangun.
                </p>
                
                <!-- Daftar Manfaat -->
                <div class="mb-4">
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0 me-3">
                            <i class="fas fa-arrow-right text-primary"></i>
                        </div>
                        <div>
                            <strong>Kemudahan Akses</strong>
                            <p class="text-muted small mb-0">Sampaikan aspirasi langsung dari perangkatmu</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0 me-3">
                            <i class="fas fa-arrow-right text-primary"></i>
                        </div>
                        <div>
                            <strong>Tindak Lanjut Cepat</strong>
                            <p class="text-muted small mb-0">Setiap laporan akan diproses maksimal 3x24 jam</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0 me-3">
                            <i class="fas fa-arrow-right text-primary"></i>
                        </div>
                        <div>
                            <strong>Kategorisasi Cerdas</strong>
                            <p class="text-muted small mb-0">Aspirasi langsung diteruskan ke bidang terkait</p>
                        </div>
                    </div>
                </div>
                
                <!-- Call to Action Mini -->
                <div class="mt-4 p-3 bg-light rounded-3" style="border-left: 4px solid #4facfe;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-quote-right fa-2x text-primary opacity-50 me-3"></i>
                        <div>
                            <small class="text-muted d-block">Bersama SiPena</small>
                            <strong style="color: #2c3e50;">Wujudkan SMK Maskumambang yang lebih maju</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ================= FOOTER ================= -->
<div class="container-fluid bg-dark text-white-50 py-4 text-center">
    <p class="m-0">
        &copy; 2026 SiPena | Sarana Pengaduan Sekolah
    </p>
</div>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Script untuk memastikan modal berfungsi
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, Bootstrap 5 ready');
    
    const modalButton = document.querySelector('button[data-bs-target="#modalAspirasi"]');
    if (modalButton) {
        modalButton.addEventListener('click', function() {
            console.log('Modal button clicked');
        });
    }
    
    // Cek apakah Bootstrap terload
    if (typeof bootstrap === 'undefined') {
        console.error('Bootstrap is not loaded!');
    } else {
        console.log('Bootstrap loaded successfully');
    }
});
</script>

</body>
</html>