<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark fixed-top">
    <a class="navbar-brand ps-3" href="{{ route('admin.dashboard') }}">
        <i class="fas fa-comments me-2"></i>
        Si Admin
    </a>

    <button id="sidebarToggle" class="btn btn-sm btn-outline-light ms-2">
        <i class="fas fa-bars"></i>
    </button>

    <!-- User Dropdown -->
    <ul class="navbar-nav ms-auto me-3">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown"
               role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-circle fa-fw"></i>
                <span class="d-none d-md-inline">Admin</span>
            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow"
                aria-labelledby="userDropdown">

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form action="{{ route('logout') }}" method="POST" class="px-3">
                        @csrf
                        <button type="submit"
                                class="btn btn-link dropdown-item text-start p-0">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>

<style>
    /* Navbar tetap di atas */
    .sb-topnav {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1030;
        height: 56px;
        padding-right: 1rem;
    }

    /* Padding untuk konten agar tidak tertutup navbar */
    body {
        padding-top: 56px !important;
    }

    /* Style untuk dropdown user */
    .dropdown-menu-end {
        margin-top: 10px;
    }
    
    .dropdown-header {
        min-width: 200px;
    }
    
    .logout-btn {
        cursor: pointer;
    }
    
    .logout-btn:hover {
        background-color: #f8f9fa !important;
    }
</style>

<script>
    // Script untuk toggle sidebar
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarToggle = document.getElementById('sidebarToggle');
        
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                document.body.classList.toggle('sb-sidenav-toggled');
                
                // Simpan state di localStorage
                if (document.body.classList.contains('sb-sidenav-toggled')) {
                    localStorage.setItem('sb|sidebar-toggle', 'true');
                } else {
                    localStorage.setItem('sb|sidebar-toggle', 'false');
                }
            });
        }
        
        // Periksa state sebelumnya
        const sidebarToggled = localStorage.getItem('sb|sidebar-toggle');
        if (sidebarToggled === 'true') {
            document.body.classList.add('sb-sidenav-toggled');
        }
    });
</script>