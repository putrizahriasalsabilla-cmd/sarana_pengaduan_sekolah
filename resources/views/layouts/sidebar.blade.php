<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI PENA - Admin Dashboard</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* SIDEBAR FIXED */
        #layoutSidenav_nav {
            position: fixed;
            top: 56px; /* tinggi navbar */
            left: 0;
            width: 250px;
            height: calc(100vh - 56px);
            background-color: #212529;
            z-index: 1020;
            overflow-y: auto;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        /* Sidebar saat tertutup */
        .sb-sidenav-toggled #layoutSidenav_nav {
            transform: translateX(-250px);
        }

        /* STYLE SIDEBAR INTERNAL */
        .sb-sidenav {
            background-color: #212529;
            color: white;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .sb-sidenav-menu {
            padding: 20px 0;
            flex: 1;
            overflow-y: auto;
        }

        /* NAV LINK STYLING */
        .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            padding: 12px 20px;
            margin: 2px 10px;
            border-radius: 6px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white !important;
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white !important;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }

        .sb-nav-link-icon {
            width: 20px;
            text-align: center;
            margin-right: 12px;
            font-size: 1.1rem;
        }

        /* SIDEBAR HEADING */
        .sidebar-heading {
            font-size: 0.75rem;
            padding: 0 25px;
            margin-top: 25px;
            margin-bottom: 10px;
            color: #adb5bd;
            letter-spacing: 0.5px;
            font-weight: 600;
            text-transform: uppercase;
        }

        /* SUB MENU */
        .sb-sidenav-menu-nested {
            padding-left: 30px;
            margin: 5px 0;
        }

        .sb-sidenav-menu-nested .nav-link {
            padding: 8px 15px;
            font-size: 0.9rem;
            margin: 1px 10px;
            background-color: rgba(255, 255, 255, 0.05);
        }

        .sb-sidenav-menu-nested .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
        }

        .sb-sidenav-menu-nested .nav-link.active {
            background: rgba(13, 110, 253, 0.2);
            border-left: 3px solid #0d6efd;
        }

        /* DROPDOWN ARROW */
        .sb-sidenav-collapse-arrow {
            margin-left: auto;
            transition: transform 0.3s ease;
        }

        .nav-link[aria-expanded="true"] .sb-sidenav-collapse-arrow {
            transform: rotate(180deg);
        }

        .nav-link[aria-expanded="true"] .sb-sidenav-collapse-arrow i {
            color: #0d6efd;
        }

        /* DIVIDER */
        .dropdown-divider {
            border-color: rgba(255, 255, 255, 0.1);
            margin: 20px 25px;
            opacity: 0.5;
        }

        /* SCROLLBAR STYLING */
        #layoutSidenav_nav::-webkit-scrollbar {
            width: 5px;
        }

        #layoutSidenav_nav::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        #layoutSidenav_nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }

        #layoutSidenav_nav::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            #layoutSidenav_nav {
                transform: translateX(-250px);
                width: 250px;
            }
            
            .sb-sidenav-toggled #layoutSidenav_nav {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<nav id="layoutSidenav_nav" class="sb-sidenav">
    <div class="sb-sidenav-menu">
        <div class="nav">

            <!-- DASHBOARD -->
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-bold' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <span class="sb-nav-link-icon">
                    <i class="fas fa-tachometer-alt"></i>
                </span>
                <span>Dashboard</span>
            </a>

            <hr class="dropdown-divider mx-3">

            <div class="sidebar-heading">
                MANAJEMEN ASPIRASI
            </div>

            <!-- DROPDOWN ASPIRASI -->
            <a class="nav-link collapsed {{ request()->routeIs('admin.aspirasi.*') ? 'active fw-bold' : '' }}"
               href="#"
               data-bs-toggle="collapse"
               data-bs-target="#collapseAspirasi"
               aria-expanded="{{ request()->routeIs('admin.aspirasi.*') ? 'true' : 'false' }}">
                <span class="sb-nav-link-icon">
                    <i class="fas fa-comments"></i>
                </span>
                <span>Aspirasi Siswa</span>
                <span class="sb-sidenav-collapse-arrow">
                    <i class="fas fa-angle-down"></i>
                </span>
            </a>

            <!-- ISI DROPDOWN -->
            <div class="collapse {{ request()->routeIs('admin.aspirasi.*') ? 'show' : '' }}"
                 id="collapseAspirasi">
                <nav class="sb-sidenav-menu-nested nav">
                    <a class="nav-link {{ request()->routeIs('admin.aspirasi.index') ? 'active fw-bold' : '' }}"
                       href="{{ route('admin.aspirasi.index') }}">
                        <i class="fas fa-list me-2"></i>
                        List Aspirasi
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.aspirasi.feedback') ? 'active fw-bold' : '' }}"
                       href="{{ route('admin.aspirasi.feedback') }}">
                        <i class="fas fa-reply me-2"></i>
                        Feedback
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.aspirasi.riwayat') ? 'active fw-bold' : '' }}"
                       href="{{ route('admin.aspirasi.riwayat') }}">
                        <i class="fas fa-history me-2"></i>
                        Riwayat
                    </a>
                </nav>
            </div>

            <hr class="dropdown-divider mx-3">

            <div class="sidebar-heading">
                MASTER DATA
            </div>

            <a class="nav-link {{ request()->routeIs('admin.siswa*') ? 'active fw-bold' : '' }}"
               href="{{ route('admin.siswa') }}">
                <span class="sb-nav-link-icon">
                    <i class="fas fa-users"></i>
                </span>
                <span>Data Siswa</span>
            </a>

            <a class="nav-link {{ request()->routeIs('admin.kategori*') ? 'active fw-bold' : '' }}"
               href="{{ route('admin.kategori') }}">
                <span class="sb-nav-link-icon">
                    <i class="fas fa-tags"></i>
                </span>
                <span>Kategori</span>
            </a>

            <a class="nav-link {{ request()->routeIs('admin.user*') ? 'active fw-bold' : '' }}"
               href="{{ route('admin.user') }}">
                <span class="sb-nav-link-icon">
                    <i class="fas fa-user-shield"></i>
                </span>
                <span>Pengguna</span>
            </a>

            <hr class="dropdown-divider mx-3">

            <div class="sidebar-heading">
                LAPORAN
            </div>

            <a class="nav-link {{ request()->routeIs('admin.laporan') ? 'active fw-bold' : '' }}"
               href="{{ route('admin.laporan') }}">
                <span class="sb-nav-link-icon">
                    <i class="fas fa-file-alt"></i>
                </span>
                <span>Laporan Aspirasi</span>
            </a>

        </div>
    </div>
    
    <!-- SIDEBAR FOOTER (Optional) -->
    <div class="sb-sidenav-footer p-3 text-center border-top" style="border-color: rgba(255,255,255,0.1) !important;">
        <small class="text-white-50">SI Admin</small>
    </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Auto-open dropdown jika di halaman aspirasi
    document.addEventListener('DOMContentLoaded', function() {
        if (window.location.pathname.includes('aspirasi') || 
            window.location.pathname.includes('admin.aspirasi')) {
            const collapseElement = document.getElementById('collapseAspirasi');
            if (collapseElement) {
                const bsCollapse = new bootstrap.Collapse(collapseElement, {
                    toggle: false
                });
                bsCollapse.show();
                
                // Update parent link
                const parentLink = document.querySelector('[data-bs-target="#collapseAspirasi"]');
                if (parentLink) {
                    parentLink.setAttribute('aria-expanded', 'true');
                    parentLink.classList.remove('collapsed');
                }
            }
        }
        
        // Highlight active link in nested menu
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    });
</script>

</body>
</html>