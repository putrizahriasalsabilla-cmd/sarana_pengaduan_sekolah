<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Aspirasi | SiPena</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link href="{{ asset('assets/img/favicon.ico') }}" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- CSS -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style>
        .form-section {
            border: 2px dashed #007bff;
            border-radius: 10px;
        }
        .table-section {
            border: 2px solid #28a745;
            border-radius: 10px;
        }
        .status-badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 15px;
        }
        .badge-menunggu { background-color: #ffc107; color: #212529; }
        .badge-diproses { background-color: #17a2b8; color: white; }
        .badge-selesai { background-color: #28a745; color: white; }
        .badge-ditolak { background-color: #dc3545; color: white; }
        
        .my-aspirasi-row {
            background-color: #f0f8ff !important;
            border-left: 4px solid #007bff;
        }
        .other-aspirasi-row {
            background-color: #f8f9fa;
        }
        
        .keterangan-cell {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .detail-card {
            border: 2px solid #6f42c1;
            border-radius: 10px;
        }
        
        .stat-card {
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
    </style>
</head>

<body>
<!-- NAVBAR -->
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white navbar-light py-3 px-lg-5">
    <a href="{{ route('landing') }}" class="navbar-brand">
        <h1 class="m-0 text-uppercase text-primary">
            <i class="fa fa-book-reader mr-3"></i>SiPena
        </h1>
    </a>

    <div class="collapse navbar-collapse justify-content-end">
        <div class="navbar-nav mr-4">
            <a href="{{ url('/') }}" class="nav-item nav-link">Beranda</a>
            <a href="{{ url('/aspirasi') }}" class="nav-item nav-link active">Aspirasi</a>
        </div>

        <!-- PROFIL SISWA -->
        <div class="navbar-nav mr-3">
            <span class="nav-link text-primary font-weight-bold">
                <i class="fas fa-user mr-1"></i>Siswa
            </span>
        </div>

        <!-- LOGOUT -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-danger btn-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="container my-5">
    <!-- ALERT MESSAGES -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fa fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <!-- DETAIL VIEW (jika mengakses detail) -->
    @if(isset($aspirasi) && $aspirasi)
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow detail-card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fa fa-file-alt mr-2"></i>Detail Aspirasi
                        </h4>
                        <a href="{{ url('/aspirasi') }}" class="btn btn-light btn-sm">
                            <i class="fa fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>

                    <div class="card-body">
                        @php
                            $isOwner = $aspirasi->nisn == auth()->user()->nisn;
                            $statusClass = strtolower($aspirasi->status);
                        @endphp

                        <!-- Info Utama -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="border rounded p-3">
                                    <h6 class="text-muted">Informasi Pengaju</h6>
                                    <p class="mb-2">
                                        <strong>NISN:</strong> {{ $aspirasi->nisn }}
                                    </p>
                                    <p class="mb-2">
                                        <strong>Nama:</strong> {{ $aspirasi->siswa->nama ?? '-' }}
                                    </p>
                                    <p class="mb-0">
                                        <strong>Tanggal:</strong> 
                                        {{ \Carbon\Carbon::parse($aspirasi->tgl_input)->format('d F Y') }}
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3">
                                    <h6 class="text-muted">Status & Kategori</h6>
                                    <p class="mb-2">
                                        <strong>Status:</strong> 
                                        <span class="badge status-badge badge-{{ $statusClass }}">
                                            {{ ucfirst($aspirasi->status) }}
                                        </span>
                                    </p>
                                    <p class="mb-2">
                                        <strong>Kategori:</strong> 
                                        {{ $aspirasi->kategori->nama_kategori ?? '-' }}
                                    </p>
                                    <p class="mb-0">
                                        <strong>Lokasi:</strong> {{ $aspirasi->lokasi }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Isi Aspirasi -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fa fa-comment-dots mr-2"></i>Isi Aspirasi
                            </h5>
                            <div class="border rounded p-4 bg-light">
                                <p class="mb-0">{{ $aspirasi->keterangan }}</p>
                            </div>
                        </div>

                        <!-- Feedback Admin -->
                        @if($aspirasi->feedback_admin)
                            <div class="mb-4">
                                <h5 class="text-success mb-3">
                                    <i class="fa fa-user-tie mr-2"></i>Feedback Admin
                                </h5>
                                <div class="border-left border-success pl-3">
                                    <div class="p-3 bg-light rounded">
                                        <p class="mb-0">{{ $aspirasi->feedback_admin }}</p>
                                        @if($aspirasi->updated_at)
                                            <small class="text-muted mt-2 d-block">
                                                <i class="fa fa-clock mr-1"></i>
                                                Diperbarui: {{ $aspirasi->updated_at->format('d F Y H:i') }}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Komentar Siswa -->
                        @if($aspirasi->komentar_siswa)
                            <div class="mb-4">
                                <h5 class="text-info mb-3">
                                    <i class="fa fa-user mr-2"></i>
                                    Komentar {{ $isOwner ? 'Anda' : 'Siswa' }}
                                </h5>
                                <div class="border-left border-info pl-3">
                                    <div class="p-3 bg-light rounded">
                                        <p class="mb-0">{{ $aspirasi->komentar_siswa }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Form Komentar (Hanya untuk pemilik) -->
                        @if($isOwner && $aspirasi->feedback_admin && !$aspirasi->komentar_siswa)
                            <div class="mt-4 p-4 border rounded bg-light">
                                <h5 class="text-primary mb-3">
                                    <i class="fa fa-reply mr-2"></i>Beri Komentar
                                </h5>
                                <form action="{{ route('aspirasi.comment', $aspirasi->id) }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label>Tanggapan Anda terhadap feedback admin:</label>
                                        <textarea name="komentar" rows="3" class="form-control" 
                                                  placeholder="Berikan komentar atau tanggapan Anda..." 
                                                  required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-paper-plane mr-2"></i>Kirim Komentar
                                    </button>
                                </form>
                            </div>
                        @endif

                        <!-- Pesan Informasi -->
                        <div class="alert alert-info mt-4">
                            <i class="fa fa-info-circle mr-2"></i>
                            @if($isOwner)
                                @if(!$aspirasi->feedback_admin)
                                    Aspirasi Anda sedang dalam proses peninjauan oleh admin.
                                @elseif(!$aspirasi->komentar_siswa)
                                    Anda dapat memberikan komentar terhadap feedback dari admin.
                                @else
                                    Terima kasih telah memberikan komentar.
                                @endif
                            @else
                                Anda hanya dapat melihat aspirasi ini. Hanya pemilik aspirasi yang bisa menambahkan komentar.
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- DEFAULT VIEW (Form + Tabel) -->
        <div class="row">
            <!-- FORM INPUT ASPIRASI -->
            <div class="col-lg-5 mb-4">
                <div class="card shadow form-section">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fa fa-edit mr-2"></i>Form Input Aspirasi
                        </h4>
                        <small class="font-italic">Data akan disimpan ke tabel inputaspirasi</small>
                    </div>

                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('aspirasi.store') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label class="font-weight-bold">NISN</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ auth()->user()->nisn }}" readonly>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Kategori</label>
                                <select name="id_kategori" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($kategori as $k)
                                        <option value="{{ $k->id }}" 
                                            {{ old('id_kategori') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Lokasi Kejadian</label>
                                <input type="text" name="lokasi" class="form-control" 
                                       value="{{ old('lokasi') }}" 
                                       placeholder="Contoh: Ruang Kelas 10A" required>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Isi Aspirasi</label>
                                <textarea name="keterangan" rows="4" class="form-control" 
                                          placeholder="Jelaskan aspirasi Anda secara detail..." required>{{ old('keterangan') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fa fa-paper-plane mr-2"></i>Kirim Aspirasi
                            </button>
                        </form>
                    </div>
                </div>

                <!-- STATISTIK -->
                <div class="card shadow mt-4 stat-card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fa fa-chart-pie mr-2"></i>Statistik Aspirasi
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $myNisn = auth()->user()->nisn;
                            $myAspirasis = $aspirasis->where('nisn', $myNisn);
                        @endphp
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <h3 class="text-primary">{{ $myAspirasis->count() }}</h3>
                                <small class="text-muted">Total Anda</small>
                            </div>
                            <div class="col-6 mb-3">
                                <h3 class="text-success">
                                    {{ $myAspirasis->where('status', 'selesai')->count() }}
                                </h3>
                                <small class="text-muted">Selesai</small>
                            </div>
                            <div class="col-6">
                                <h3 class="text-warning">
                                    {{ $myAspirasis->where('status', 'menunggu')->count() }}
                                </h3>
                                <small class="text-muted">Menunggu</small>
                            </div>
                            <div class="col-6">
                                <h3 class="text-info">
                                    {{ $myAspirasis->where('status', 'diproses')->count() }}
                                </h3>
                                <small class="text-muted">Diproses</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL ASPIRASI -->
            <div class="col-lg-7">
                <div class="card shadow table-section">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">
                                <i class="fa fa-table mr-2"></i>Tabel Aspirasi
                            </h4>
                            <small class="font-italic">Data dari tabel aspirasi (tampilan semua)</small>
                        </div>
                        <span class="badge badge-light">
                            Total: {{ $aspirasis->total() }}
                        </span>
                    </div>

                    <div class="card-body">
                        @if ($aspirasis->isEmpty())
                            <div class="alert alert-info text-center">
                                <i class="fa fa-info-circle mr-2"></i>
                                Belum ada aspirasi yang diajukan.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="bg-light">
                                        <tr>
                                            <th width="50">#</th>
                                            <th>Tanggal</th>
                                            <th>Kategori</th>
                                            <th>Status</th>
                                            <th width="120">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($aspirasis as $item)
                                            @php
                                                $isOwner = $item->nisn == auth()->user()->nisn;
                                                $statusClass = strtolower($item->status);
                                            @endphp
                                            <tr class="{{ $isOwner ? 'my-aspirasi-row' : 'other-aspirasi-row' }}">
                                                <td>{{ $loop->iteration + ($aspirasis->currentPage() - 1) * $aspirasis->perPage() }}</td>
                                                <td>
                                                    <small>{{ \Carbon\Carbon::parse($item->tgl_input)->format('d/m/Y') }}</small>
                                                </td>
                                                <td>
                                                    <span class="badge badge-secondary">
                                                        {{ $item->kategori->nama_kategori ?? '-' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge status-badge badge-{{ $statusClass }}">
                                                        {{ ucfirst($item->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ url('/aspirasi/' . $item->id) }}" 
                                                       class="btn btn-sm btn-outline-primary btn-detail">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    @if($isOwner && $item->feedback_admin && !$item->komentar_siswa)
                                                        <span class="badge badge-info ml-1" 
                                                              data-toggle="tooltip" 
                                                              title="Ada feedback admin">
                                                            <i class="fa fa-comment"></i>
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-3">
                                {{ $aspirasis->links() }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- LEGENDA -->
                <div class="card shadow mt-3">
                    <div class="card-body py-2">
                        <div class="row">
                            <div class="col-6">
                                <span class="badge badge-primary mr-2">→</span>
                                <small>Aspirasi Anda</small>
                            </div>
                            <div class="col-6">
                                <span class="badge badge-secondary mr-2">→</span>
                                <small>Aspirasi Siswa Lain</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- FOOTER -->
<div class="container-fluid bg-dark text-white-50 py-4 text-center">
    <p class="m-0">
        &copy; 2026 SiPena | Sarana Pengaduan Sekolah
    </p>
</div>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        // Auto dismiss alerts
        setTimeout(function() {
            $('.alert').alert('close');
        }, 5000);
        
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
</body>
</html>