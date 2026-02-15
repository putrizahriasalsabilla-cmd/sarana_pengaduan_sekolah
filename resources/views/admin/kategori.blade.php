<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SI PENA - Data Kategori</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    {{-- CSS / Bootstrap --}}
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        #layoutSidenav {
            display: flex;
        }

        #layoutSidenav_nav {
            width: 250px;
            position: fixed;
            top: 56px;
            left: 0;
            height: calc(100vh - 56px);
            transition: all .3s ease;
        }

        #layoutSidenav_content {
            margin-left: 250px;
            width: 100%;
            transition: all .3s ease;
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

        /* STYLE YANG SAMA DENGAN FILE DATA SISWA */
        .feedback-table th {
            background-color: #2c3e50 !important;
            color: white;
            font-weight: 600;
            padding: 12px 15px;
            border: none;
        }
        
        .feedback-table td {
            padding: 12px 15px;
            vertical-align: middle;
            border-color: #dee2e6;
        }
        
        .feedback-table tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }
        
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            border-radius: 6px;
            font-weight: 500;
            padding: 6px 15px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }
        
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            border-radius: 6px;
            font-weight: 500;
            padding: 6px 15px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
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
        
        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            border-radius: 6px;
            font-weight: 500;
            padding: 6px 15px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }
        
        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            border-radius: 6px;
            font-weight: 500;
            padding: 6px 15px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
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
        
        .empty-state {
            padding: 40px 20px;
            text-align: center;
            color: #6c757d;
        }
        
        .empty-state td {
            border: none;
        }
        
        .input-group .form-control {
            border-radius: 6px;
        }
        
        .input-group .btn {
            border-radius: 6px;
        }
        
        @media (max-width: 768px) {
            .table-responsive {
                border: none;
            }
            
            .feedback-table th,
            .feedback-table td {
                padding: 8px 10px;
                font-size: 0.9rem;
            }
            
            .btn-group {
                flex-direction: column;
                gap: 5px;
            }
            
            .btn-group .btn {
                width: 100%;
            }
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            border-radius: 10px;
        }
        
        .alert-success {
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .alert-danger {
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        h3 {
            color: #2c3e50;
            font-weight: 600;
        }
        
        .badge-id {
            background-color: #f8f9fa;
            color: #495057;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 0.85rem;
            border: 1px solid #dee2e6;
            font-weight: 500;
        }
        
        .kategori-name {
            font-weight: 500;
            color: #2c3e50;
        }
    </style>
</head>
<body class="sb-sidenav-toggled">

{{-- Navbar --}}
@include('layouts.navbar')

<div id="layoutSidenav">

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Main Content --}}
    <div id="layoutSidenav_content">
        <div class="container-fluid px-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
                <h3 class="mb-0">Data Kategori</h3>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                    <i class="fas fa-plus me-1"></i> Tambah Data
                </button>
            </div>

            {{-- FORM SEARCH --}}
            <form action="{{ route('admin.kategori') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Cari Nama Kategori..."
                           value="{{ request('search') }}">
                    <button class="btn btn-success" type="submit">
                        <i class="fas fa-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('admin.kategori') }}" class="btn btn-secondary">
                        <i class="fas fa-redo me-1"></i> Reset
                    </a>
                </div>
            </form>

            {{-- ALERTS --}}
            @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Terjadi Kesalahan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            {{-- TABLE --}}
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover feedback-table mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" width="80">ID</th>
                                    <th>Nama Kategori</th>
                                    <th class="text-center" width="180">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kategori as $k)
                                <tr>
                                    <td class="text-center align-middle">
                                        <span class="badge-id">{{ $k->id }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <span class="kategori-name">{{ $k->nama_kategori }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button class="btn btn-warning" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#edit{{ $k->id }}">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </button>
                                            
                                            <form action="{{ route('admin.kategori.delete', $k->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin hapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger">
                                                    <i class="fas fa-trash me-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- MODAL EDIT --}}
                                <div class="modal fade" id="edit{{ $k->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('admin.kategori.update', $k->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Kategori</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama Kategori</label>
                                                        <input type="text" name="nama_kategori" class="form-control" 
                                                               value="{{ $k->nama_kategori }}" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        <div style="padding: 50px 20px;">
                                            <i class="fas fa-tags fa-2x mb-3" style="color: #dee2e6;"></i>
                                            <h5 style="color: #6c757d; margin-bottom: 10px;">Data kategori belum ada</h5>
                                            <p style="color: #adb5bd;">Tambahkan data kategori terlebih dahulu.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- PAGINATION --}}
            @if($kategori->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted">
                    Menampilkan {{ $kategori->firstItem() }} - {{ $kategori->lastItem() }} dari {{ $kategori->total() }} data
                </div>
                <div>
                    {{ $kategori->links() }}
                </div>
            </div>
            @endif

            {{-- Time Display --}}
            <div class="text-end mt-4">
                <small class="text-muted">
                    <i class="far fa-clock"></i>
                    <span id="currentTime">12:59 PM</span>
                    <span id="currentDate">1/31/2026</span>
                </small>
            </div>

        </div>

        {{-- Footer --}}
        @include('layouts.footer')

    </div> {{-- End layoutSidenav_content --}}
</div> {{-- End layoutSidenav --}}

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" 
                               placeholder="Masukkan nama kategori" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('assets/js/scripts.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update time display
    function updateDateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });
        const dateString = now.toLocaleDateString('en-US', {
            month: 'numeric',
            day: 'numeric',
            year: 'numeric'
        });
        
        const timeElement = document.getElementById('currentTime');
        const dateElement = document.getElementById('currentDate');
        
        if (timeElement) timeElement.textContent = timeString;
        if (dateElement) dateElement.textContent = dateString;
    }
    
    updateDateTime();
    setInterval(updateDateTime, 60000);
});
</script>
</body>
</html>