 <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SI PENA - Data Siswa</title>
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

        /* STYLE YANG SAMA DENGAN FILE SEBELUMNYA */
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
        
        .btn-feedback-action {
            background-color: #28a745;
            border-color: #28a745;
            border-radius: 6px;
            font-weight: 500;
            padding: 6px 15px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }
        
        .btn-feedback-action:hover {
            background-color: #218838;
            border-color: #1e7e34;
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
        
        .form-control[readonly] {
            background-color: #f8f9fa;
            color: #6c757d;
        }
        
        .empty-state {
            padding: 40px 20px;
            text-align: center;
            color: #6c757d;
        }
        
        .empty-state td {
            border: none;
        }
        
        .info-summary {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }
        
        /* STYLE KHUSUS UNTUK DATA SISWA */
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
        
        /* BUTTON IMPORT BARU */
        .btn-import {
            background-color: #6f42c1;
            border-color: #6f42c1;
            border-radius: 6px;
            font-weight: 500;
            padding: 6px 15px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
            color: white;
        }
        
        .btn-import:hover {
            background-color: #5a2dac;
            border-color: #5a2dac;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(111, 66, 193, 0.2);
            color: white;
        }
        
        .input-group .form-control {
            border-radius: 6px;
        }
        
        .input-group .btn {
            border-radius: 6px;
        }
        
        /* STYLE UNTUK CREDENTIAL TABLE */
        .table-sm td, .table-sm th {
            padding: 0.5rem;
            vertical-align: middle;
        }
        
        .table-sm code {
            background: #f8f9fa;
            padding: 3px 6px;
            border-radius: 4px;
            color: #d63384;
        }
        
        .alert-info {
            background: linear-gradient(135deg, #cff4fc 0%, #b6effb 100%);
            border-left: 5px solid #0dcaf0;
            color: #055160;
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffe69c 100%);
            border-left: 5px solid #ffc107;
            color: #664d03;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d1e7dd 0%, #badbcc 100%);
            border-left: 5px solid #198754;
            color: #0f5132;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%);
            border-left: 5px solid #dc3545;
            color: #842029;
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
            
            .d-flex.justify-content-between.align-items-center {
                flex-direction: column;
                gap: 15px;
            }
            
            .d-flex.justify-content-between.align-items-center .btn-group {
                width: 100%;
            }
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            border-radius: 10px;
        }
        
        h3 {
            color: #2c3e50;
            font-weight: 600;
        }
        
        .badge-jurusan {
            background-color: #f8f9fa;
            color: #495057;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.85rem;
            border: 1px solid #dee2e6;
        }
        
        .badge-kelas {
            background-color: #e8f4fd;
            color: #007bff;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.85rem;
            border: 1px solid #b3d7ff;
        }
        
        /* FILE INFO STYLE */
        .file-info {
            background-color: #f8f9fa;
            border-radius: 6px;
            padding: 12px;
            margin-top: 10px;
            border: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .file-info i {
            color: #28a745;
            font-size: 1.2rem;
        }
        
        .format-info {
            background-color: #e9ecef;
            border-radius: 6px;
            padding: 15px;
            margin-top: 15px;
            border: 1px solid #dee2e6;
            font-size: 0.85rem;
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
                <h3 class="mb-0">Data Siswa</h3>
                <div class="btn-group">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
                        <i class="fas fa-plus me-1"></i> Tambah Data
                    </button>
                </div>
            </div>

            {{-- FORM SEARCH --}}
            <form action="{{ route('admin.siswa') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Cari NISN atau Nama..."
                           value="{{ request('search') }}">
                    <button class="btn btn-success" type="submit">
                        <i class="fas fa-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('admin.siswa') }}" class="btn btn-secondary">
                        <i class="fas fa-redo me-1"></i> Reset
                    </a>
                </div>
            </form>

            {{-- ALERT SUCCESS MANUAL + CREDENTIAL --}}
            @if(session('success'))
                @if(strpos(session('success'), 'Username:') !== false)
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div class="flex-grow-1">
                            <h6 class="mb-2"><strong>{{ session('success') }}</strong></h6>
                            <p class="mb-0 small">
                                <i class="fas fa-info-circle me-1"></i>
                                Password adalah NISN siswa. Gunakan untuk login.
                            </p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @else
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
            @endif

            {{-- VALIDATION ERROR --}}
            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4">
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

            {{-- TABLE --}}
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover feedback-table mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">NISN</th>
                                    <th>Nama</th>
                                    <th class="text-center">Kelas</th>
                                    <th class="text-center">Jurusan</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($siswa as $s)
                                <tr>
                                    <td class="text-center align-middle">{{ $s->nisn }}</td>
                                    <td class="align-middle"><strong>{{ $s->nama }}</strong></td>
                                    <td class="text-center align-middle">
                                        <span class="badge-kelas">{{ $s->kelas }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge-jurusan">{{ $s->jurusan }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#edit{{ $s->nisn }}">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </button>

                                            <form action="{{ route('admin.siswa.delete', $s->nisn) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger" onclick="return confirm('Yakin hapus?')">
                                                    <i class="fas fa-trash me-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- MODAL EDIT --}}
                                <div class="modal fade" id="edit{{ $s->nisn }}">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('admin.siswa.update', $s->nisn) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Data Siswa</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">NISN</label>
                                                        <input class="form-control" value="{{ $s->nisn }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama</label>
                                                        <input name="nama" class="form-control" value="{{ $s->nama }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Kelas</label>
                                                        <select name="kelas" class="form-control" required>
                                                            <option {{ $s->kelas == 'X' ? 'selected' : '' }}>X</option>
                                                            <option {{ $s->kelas == 'XI' ? 'selected' : '' }}>XI</option>
                                                            <option {{ $s->kelas == 'XII' ? 'selected' : '' }}>XII</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Jurusan</label>
                                                        <select name="jurusan" class="form-control" required>
                                                            <option {{ $s->jurusan == 'RPL' ? 'selected' : '' }}>RPL</option>
                                                            <option {{ $s->jurusan == 'FKK' ? 'selected' : '' }}>FKK</option>
                                                            <option {{ $s->jurusan == 'BDP' ? 'selected' : '' }}>BDP</option>
                                                        </select>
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
                                    <td colspan="5" class="empty-state">
                                        <div style="padding: 50px 20px;">
                                            <i class="fas fa-users fa-2x mb-3" style="color: #dee2e6;"></i>
                                            <h5 style="color: #6c757d; margin-bottom: 10px;">Data siswa belum ada</h5>
                                            <p style="color: #adb5bd;">Tambahkan data siswa terlebih dahulu.</p>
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
            <div class="d-flex justify-content-center mt-4">
                {{ $siswa->appends(request()->all())->links() }}
            </div>
        </div>

        {{-- Footer --}}
        @include('layouts.footer')

    </div> {{-- End layoutSidenav_content --}}
</div> {{-- End layoutSidenav --}}

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="tambahModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.siswa.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">NISN</label>
                        <input name="nisn" class="form-control" placeholder="NISN" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input name="nama" class="form-control" placeholder="Nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="kelas" class="form-control" required>
                            <option value="">Pilih Kelas</option>
                            <option>X</option>
                            <option>XI</option>
                            <option>XII</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <select name="jurusan" class="form-control" required>
                            <option value="">Pilih Jurusan</option>
                            <option>RPL</option>
                            <option>FKK</option>
                            <option>BDP</option>
                        </select>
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
let selectedFile = null;

function handleFileSelect(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    // Validasi file
    const allowedTypes = ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv'];
    const fileExtension = file.name.split('.').pop().toLowerCase();
    
    if (!allowedTypes.includes(file.type) && !['xlsx', 'xls', 'csv'].includes(fileExtension)) {
        alert('Format file tidak didukung. Silakan pilih file Excel (.xlsx, .xls, .csv)');
        resetFileInput();
        return;
    }
    
    // Validasi ukuran (max 5MB)
    const maxSize = 5 * 1024 * 1024;
    if (file.size > maxSize) {
        alert('Ukuran file terlalu besar. Maksimal 5MB');
        resetFileInput();
        return;
    }
    
    selectedFile = file;
    showUploadSection(file);
}

function showUploadSection(file) {
    // Tampilkan info file
    const fileInfo = `
        <div class="file-info">
            <i class="fas fa-file-excel"></i>
            <div class="flex-grow-1">
                <strong>${file.name}</strong>
                <small class="text-muted d-block">${formatFileSize(file.size)}</small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="cancelUpload()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    document.getElementById('fileInfoContainer').innerHTML = fileInfo;
    document.getElementById('uploadSection').style.display = 'block';
    
    // Set file untuk form hidden
    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(selectedFile);
    document.getElementById('hiddenFileInput').files = dataTransfer.files;
    
    // Scroll ke upload section
    document.getElementById('uploadSection').scrollIntoView({ behavior: 'smooth' });
}

function cancelUpload() {
    resetFileInput();
    document.getElementById('uploadSection').style.display = 'none';
    document.getElementById('fileInfoContainer').innerHTML = '';
    selectedFile = null;
}

function resetFileInput() {
    document.getElementById('fileExcel').value = '';
    document.getElementById('hiddenFileInput').value = '';
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Form submission handler
document.getElementById('importForm').addEventListener('submit', function(e) {
    if (!selectedFile) {
        e.preventDefault();
        alert('Silakan pilih file terlebih dahulu');
        return;
    }
    
    // Show loading state
    const submitBtn = document.getElementById('submitImportBtn');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';
    submitBtn.disabled = true;
});
</script>
</body>
</html>