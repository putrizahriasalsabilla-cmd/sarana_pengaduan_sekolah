<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Si Pena | Form Input Aspirasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link href="{{ asset('assets/img/favicon.ico') }}" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Open Sans', sans-serif;
        }
        
        /* Navbar Styling */
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand h1 {
            font-family: 'Jost', sans-serif;
            font-weight: 700;
        }
        
        .navbar-nav .nav-link {
            font-weight: 600;
            color: #333;
            margin: 0 10px;
        }
        
        .navbar-nav .nav-link.active {
            color: #0d6efd;
        }
        
        .navbar-nav .nav-link:hover {
            color: #0d6efd;
        }
        
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
            font-weight: 600;
            padding: 10px 25px;
        }
        
        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }
        
        /* Form Styling */
        .container {
            max-width: 1200px;
            margin-top: 30px;
            margin-bottom: 30px;
        }
        
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            border: none;
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
        }
        
        .card-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 20px;
            font-weight: 600;
            font-size: 1.2rem;
            font-family: 'Jost', sans-serif;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        
        /* Table Styling */
        .table {
            border-radius: 8px;
            overflow: hidden;
        }
        
        .table th {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-weight: 700;
            color: #333;
            border-bottom: 2px solid #0d6efd;
            padding: 15px;
            font-family: 'Jost', sans-serif;
        }
        
        .table td {
            padding: 15px;
            vertical-align: middle;
        }
        
        .table tbody tr {
            transition: background-color 0.3s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.05);
        }
        
        /* Badge warna kategori yang berbeda */
        .badge {
            padding: 8px 12px;
            font-weight: 600;
            border-radius: 6px;
        }
        
        .badge.bg-saran {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important;
            color: white;
        }
        
        .badge.bg-keluhan {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%) !important;
            color: #212529;
        }
        
        .badge.bg-pujian {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
            color: white;
        }
        
        .badge.bg-masukan {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
            color: white;
        }
        
        .badge.bg-lainnya {
            background: linear-gradient(135deg, #6c757d 0%, #545b62 100%) !important;
            color: white;
        }
        
        /* Warna card untuk aspirasi siswa sendiri */
        .aspirasi-sendiri {
            border-left: 4px solid #0d6efd;
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        }
        
        /* Warna card untuk aspirasi siswa lain */
        .aspirasi-lain {
            border-left: 4px solid #dc3545;
            background: linear-gradient(135deg, #fde8e8 0%, #fbd5d5 100%);
        }
        
        /* Alert Styling */
        .alert {
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d1e7dd 0%, #badbcc 100%);
            color: #0f5132;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                margin-top: 15px;
            }
            
            .card-header {
                padding: 15px;
                font-size: 1.1rem;
            }
            
            .table th, .table td {
                padding: 10px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 px-lg-5 shadow-sm">
        <div class="container-fluid">
            <a href="{{ url('/') }}" class="navbar-brand">
                <h1 class="m-0 text-uppercase text-primary">
                    <i class="fa fa-book-reader mr-3"></i>SiPena
                </h1>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto me-4">
                    <a href="{{ url('/') }}" class="nav-item nav-link">Beranda</a>
                    <a href="{{ route('inputaspirasi.index') }}" class="nav-item nav-link active">Aspirasi</a>
                </div>
                @if(!auth()->check())
                    <a href="{{ url('/login') }}" class="btn btn-primary py-2 px-4">
                        <i class="fa fa-sign-in-alt mr-2"></i>Login
                    </a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle py-2 px-4" type="button" data-bs-toggle="dropdown">
                            <i class="fa fa-user-graduate mr-2"></i>Siswa
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fa fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="container py-5">

        {{-- Alert Success --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <i class="fa fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Alert Error --}}
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <i class="fa fa-exclamation-circle mr-2"></i>
                Terdapat kesalahan dalam pengisian form. Silakan periksa kembali.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            {{-- ================= FORM INPUT ASPIRASI ================= --}}
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-edit mr-2"></i>Form Input Aspirasi
                        <small class="d-block mt-1" style="font-size: 0.85rem; opacity: 0.9;">
                            Data akan disimpan ke tabel input aspirasi
                        </small>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('inputaspirasi.store') }}" method="POST">
                            @csrf

                            {{-- NISN --}}
                           {{-- NISN --}}
<div class="mb-3">
    <label class="form-label">NISN</label>
    <div class="input-group">
        <span class="input-group-text"><i class="fa fa-id-card"></i></span>

        @if($siswa)
            <input type="text" class="form-control" value="{{ $siswa->nisn }}" readonly>
            <input type="hidden" name="nisn" value="{{ $siswa->nisn }}">
        @else
            <input type="text" class="form-control text-danger" value="Data siswa tidak ditemukan" readonly>
        @endif

    </div>
</div>


                            {{-- KATEGORI --}}
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-tag"></i></span>
                                    <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($kategori as $k)
                                            <option value="{{ $k->id }}" {{ old('id_kategori') == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('id_kategori')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- LOKASI KEJADIAN --}}
                            <div class="mb-3">
                                <label class="form-label">Lokasi Kejadian</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-map-marker-alt"></i></span>
                                    <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" 
                                           value="{{ old('lokasi') }}" 
                                           placeholder="Contoh: Lab RPL" required>
                                </div>
                                @error('lokasi')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ISI ASPIRASI --}}
                            <div class="mb-4">
                                <label class="form-label">Isi Aspirasi</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-comment-dots"></i></span>
                                    <textarea name="keterangan" rows="4" 
                                              class="form-control @error('keterangan') is-invalid @enderror" 
                                              placeholder="Tuliskan aspirasi Anda di sini..." required>{{ old('keterangan') }}</textarea>
                                </div>
                                @error('keterangan')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3">
                                <i class="fa fa-paper-plane mr-2"></i>Kirim Aspirasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ================= TABEL ASPIRASI ================= --}}
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-table mr-2"></i>Tabel Aspirasi
                        <small class="d-block mt-1" style="font-size: 0.85rem; opacity: 0.9;">
                            Data dari tabel inputaspirasi (tampilan semua)
                        </small>
                    </div>

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <span class="badge bg-primary me-2" style="background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);">
                                    <i class="fa fa-user mr-1"></i>Aspirasi Anda
                                </span>
                                <span class="badge bg-danger" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                                    <i class="fa fa-users mr-1"></i>Aspirasi Siswa Lain
                                </span>
                            </div>
                            <div class="text-primary fw-bold">
                                <i class="fa fa-chart-bar mr-1"></i>Total: {{ $aspirasi->count() }}
                            </div>
                        </div>

                        @if($aspirasi->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th width="15%"><i class="fa fa-id-card mr-1"></i>NISN</th>
                                            <th width="20%"><i class="fa fa-tag mr-1"></i>Kategori</th>
                                            <th width="25%"><i class="fa fa-map-marker-alt mr-1"></i>Lokasi</th>
                                            <th width="40%"><i class="fa fa-comment mr-1"></i>Aspirasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($aspirasi as $item)
                                            @php
                                                // Tentukan apakah ini aspirasi siswa sendiri
                                                $isOwnAspiration = $siswa && $item->nisn == $siswa->nisn;
                                                $cardClass = $isOwnAspiration ? 'aspirasi-sendiri' : 'aspirasi-lain';
                                                
                                                // Tentukan warna badge berdasarkan kategori
                                                $badgeClass = 'bg-lainnya';
                                                if(isset($item->kategori)) {
                                                    $kategoriName = strtolower($item->kategori->nama_kategori);
                                                    if(str_contains($kategoriName, 'saran')) $badgeClass = 'bg-saran';
                                                    elseif(str_contains($kategoriName, 'keluhan')) $badgeClass = 'bg-keluhan';
                                                    elseif(str_contains($kategoriName, 'pujian')) $badgeClass = 'bg-pujian';
                                                    elseif(str_contains($kategoriName, 'masukan')) $badgeClass = 'bg-masukan';
                                                }
                                            @endphp
                                            <tr class="{{ $cardClass }}">
                                                <td>
                                                    <code class="text-muted">
                                                        {{ substr($item->nisn, 0, 4) . '****' }}
                                                        @if($isOwnAspiration)
                                                            <span class="badge bg-primary ms-1" style="font-size: 0.7em; padding: 2px 6px;">Anda</span>
                                                        @endif
                                                    </code>
                                                </td>
                                                <td>
                                                    <span class="badge {{ $badgeClass }}">
                                                        {{ $item->kategori->nama_kategori ?? 'Tidak ada kategori' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <small>{{ $item->lokasi }}</small>
                                                </td>
                                                <td>
                                                    <div style="max-height: 60px; overflow: hidden; text-overflow: ellipsis;">
                                                        {{ $item->keterangan }}
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="text-muted mb-3">
                                    <i class="fa fa-inbox fa-3x opacity-50"></i>
                                </div>
                                <h5 class="text-muted mb-2">Belum ada aspirasi</h5>
                                <p class="text-muted small">Jadilah yang pertama mengirimkan aspirasi!</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="container-fluid bg-dark text-white-50 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">
                        &copy; 2024 SiPena | Sarana Pengaduan Sekolah SMK Maskumambang
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">
                        <i class="fa fa-shield-alt mr-2"></i>Data aman & terenkripsi
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Auto dismiss alert setelah 5 detik
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                var alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    var bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });

        // Highlight form dengan error
        document.addEventListener('DOMContentLoaded', function() {
            const errorElements = document.querySelectorAll('.is-invalid');
            errorElements.forEach(function(element) {
                element.classList.add('border-danger');
            });
        });
    </script>
</body>
</html>