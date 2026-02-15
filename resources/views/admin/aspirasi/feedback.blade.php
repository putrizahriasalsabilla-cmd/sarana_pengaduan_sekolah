<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Feedback Aspirasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet">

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

        .badge-status {
            font-size: 0.75rem;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 140px;
        }

        .aspirasi-content-cell {
            max-width: 260px;
            word-wrap: break-word;
            line-height: 1.5;
        }

        .badge-category {
            padding: 4px 10px;
            border-radius: 4px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
        }

        /* Style untuk button putih seperti di kode Aspirasi Menunggu */
        .btn-action {
            border-radius: 6px;
            font-weight: 500;
            padding: 6px 12px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }
        
        .btn-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        
        .btn-detail {
            background-color: white;
            border-color: #ced4da;
            color: #333;
        }
        
        .btn-detail:hover {
            background-color: #f8f9fa;
            border-color: #ced4da;
            color: #333;
        }
        
        .btn-feedback {
            background-color: white;
            border-color: #ced4da;
            color: #333;
        }
        
        .btn-feedback:hover {
            background-color: #f8f9fa;
            border-color: #ced4da;
            color: #333;
        }
    </style>
</head>
<body>

@include('layouts.navbar')

<div id="layoutSidenav">
@include('layouts.sidebar')

<div id="layoutSidenav_content">
<main>
<div class="container-fluid px-4">

<h4 class="mt-4 mb-3">Aspirasi Sedang Diproses</h4>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
<div class="card-body p-0">
<div class="table-responsive">

<table class="table table-hover feedback-table mb-0">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Kategori</th>
    <th>Aspirasi</th>
    <th>Status</th>
    <th width="160">Aksi</th>
</tr>
</thead>

<tbody>
@forelse($aspirasi as $item)
<tr>
    <td><strong>{{ $loop->iteration }}</strong></td>

    <td>
        <strong>{{ $item->inputAspirasi->siswa->nama ?? '-' }}</strong>
    </td>

    <td>
        <span class="badge-category">
            {{ $item->kategori->nama_kategori ?? '-' }}
        </span>
    </td>

    <td class="aspirasi-content-cell">
        {{ $item->aspirasi }}
        <br>
        <small class="text-muted">
            <i class="fas fa-map-marker-alt me-1"></i>
            {{ $item->inputAspirasi->lokasi ?? '-' }}
        </small>
    </td>

    <td>
        <span class="badge bg-warning badge-status">
            {{ $item->status }}
        </span>
    </td>

    <td>
        <div class="action-buttons">

            <button class="btn btn-detail btn-action"
                    data-bs-toggle="modal"
                    data-bs-target="#detailModal{{ $item->id }}">
                <i class="fas fa-eye me-1"></i> Detail
            </button>

            <button class="btn btn-feedback btn-action"
                    data-bs-toggle="modal"
                    data-bs-target="#feedbackModal{{ $item->id }}">
                <i class="fas fa-comment me-1"></i> Feedback
            </button>

        </div>

        <!-- MODAL DETAIL -->
        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
        <div class="modal-content">

        <div class="modal-header">
            <h5 class="modal-title">Detail Aspirasi</h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <p><strong>Nama:</strong> {{ $item->inputAspirasi->siswa->nama ?? '-' }}</p>
            <p><strong>Kelas:</strong> {{ $item->inputAspirasi->siswa->kelas ?? '-' }}</p>
            <p><strong>Kategori:</strong> {{ $item->kategori->nama_kategori ?? '-' }}</p>
            <p><strong>Lokasi:</strong> {{ $item->inputAspirasi->lokasi ?? '-' }}</p>

            <hr>

            <h6>Isi Aspirasi</h6>
            <div class="alert alert-secondary">
                {{ $item->aspirasi }}
            </div>

            @if($item->feedback && count($item->feedback) > 0)
            <h6 class="mt-3">Feedback Admin</h6>
            @foreach($item->feedback as $fb)
                <div class="alert alert-info mb-2">
                    {{ $fb->isi }} <br>
                    <small class="text-muted">
                        oleh Admin • {{ $fb->created_at->format('d/m/Y H:i') }}
                    </small>
                </div>
            @endforeach
            @endif

        </div>

        <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>

        </div>
        </div>
        </div>

        <!-- MODAL FEEDBACK -->
        <div class="modal fade" id="feedbackModal{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog">
        <div class="modal-content">

        <form method="POST" action="{{ route('admin.aspirasi.feedbackStore', $item->id) }}">
        @csrf

        <div class="modal-header">
            <h5 class="modal-title">Feedback Aspirasi</h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
            <div class="alert alert-secondary">
                {{ $item->aspirasi }}
            </div>

            <input type="hidden" name="status" value="selesai">

            <textarea name="isi" class="form-control" rows="4" required></textarea>
        </div>

        <div class="modal-footer">
            <button class="btn btn-primary">Simpan & Selesai</button>
            <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>

        </form>
        </div>
        </div>
        </div>

    </td>
</tr>

@empty
<tr>
<td colspan="6" class="text-center text-muted py-4">
    Tidak ada aspirasi
</td>
</tr>
@endforelse
</tbody>

</table>
</div>
</div>
</div>

</div>
</main>

@include('layouts.footer')
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/scripts.js') }}"></script>

</body>
</html>