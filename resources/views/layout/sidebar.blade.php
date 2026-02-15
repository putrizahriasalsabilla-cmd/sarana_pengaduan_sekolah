<nav id="layoutSidenav_nav" class="sb-sidenav">
    <div class="sb-sidenav-menu">
        <div class="nav">

            <!-- DASHBOARD -->
            <a class="nav-link {{ request()->routeIs('kepsek.dashboard') ? 'active fw-bold' : '' }}"
               href="{{ route('kepsek.dashboard') }}">
                <span class="sb-nav-link-icon">
                    <i class="fas fa-tachometer-alt"></i>
                </span>
                <span>Dashboard</span>
            </a>

            <hr class="dropdown-divider mx-3">

            <div class="sidebar-heading">
                LAPORAN
            </div>

            <a class="nav-link {{ request()->routeIs('kepsek.laporan') ? 'active fw-bold' : '' }}"
               href="{{ route('kepsek.laporan') }}">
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
        transform: translateX(-250px) !important;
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
            transform: translateX(0) !important;
        }
    }
</style>