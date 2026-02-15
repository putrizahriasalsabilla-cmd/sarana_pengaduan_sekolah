<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aspirasi Menunggu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- CSS / Bootstrap --}}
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

        /* TAMBAHAN STYLE UNTUK PERBAIKAN VISUAL */
        .aspirasi-table th {
            background-color: #2c3e50 !important;
            color: white;
            font-weight: 600;
            padding: 12px 15px;
            border: none;
        }
        
        .aspirasi-table td {
            padding: 12px 15px;
            vertical-align: middle;
            border-color: #dee2e6;
        }
        
        .aspirasi-table tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }
        
        .badge-status {
            font-size: 0.75rem;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }
        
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
            background-color: #17a2b8;
            border-color: #17a2b8;
        }
        
        .btn-feedback {
            background-color: #28a745;
            border-color: #28a745;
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
        
        .alert-secondary {
            background-color: #f8f9fa;
            border-left: 4px solid #6c757d;
            border-radius: 6px;
            padding: 15px;
            margin: 10px 0;
        }
        
        .alert-info {
            background-color: #e8f4fd;
            border-left: 4px solid #17a2b8;
            border-radius: 6px;
            padding: 15px;
            margin: 10px 0;
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        
        .form-select, .form-control {
            border-radius: 6px;
            border: 1px solid #ced4da;
            padding: 8px 12px;
        }
        
        .form-select:focus, .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }
        
        .empty-state {
            padding: 40px 20px;
            text-align: center;
            color: #6c757d;
        }
        
        .empty-state td {
            border: none;
        }
        
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 140px;
        }
        
        .aspirasi-content {
            max-width: 300px;
            word-wrap: break-word;
            line-height: 1.5;
        }
        
        @media (max-width: 768px) {
            .table-responsive {
                border: none;
            }
            
            .aspirasi-table th,
            .aspirasi-table td {
                padding: 8px 10px;
                font-size: 0.9rem;
            }
            
            .action-buttons {
                min-width: 120px;
            }
        }
    </style>
</head>
<body>

{{-- Navbar --}}
@include('layouts.navbar')

<div id="layoutSidenav">

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">

                <h4 class="mt-4 mb-3" style="color: #2c3e50; font-weight: 600;">List Aspirasi</h4>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" style="border-radius: 8px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Alert untuk error validasi feedback --}}
                @if(session('error_feedback'))
                    <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 8px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error_feedback') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Alert untuk error validasi dari Laravel --}}
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 8px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Error!</strong> 
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card" style="border: none; box-shadow: 0 2px 15px rgba(0,0,0,0.08); border-radius: 10px;">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover aspirasi-table mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>NISN</th>
                                        <th>Nama</th>
                                        <th>Kategori</th>
                                        <th>Aspirasi</th>
                                        <th>Lokasi</th>
                                        <th>Status</th>
                                        <th width="160">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
@forelse($aspirasi as $item)
<tr>
    <td><strong>{{ $loop->iteration }}</strong></td>
    <td>{{ $item->inputAspirasi->nisn ?? '-' }}</td>
    <td><strong>{{ $item->inputAspirasi->siswa->nama ?? '-' }}</strong></td>
    <td><span class="badge bg-light text-dark" style="padding: 4px 10px; border-radius: 4px;">{{ $item->kategori->nama_kategori ?? '-' }}</span></td>
    <td class="aspirasi-content">{{ $item->aspirasi }}</td>
    <td>{{ $item->inputAspirasi->lokasi ?? '-' }}</td>
    <td>
        <span class="badge bg-warning badge-status">{{ $item->status }}</span>
    </td>
    <td>
        <div class="action-buttons">
            <!-- Tombol Detail -->
            <button type="button" class="btn btn-detail btn-action"
                    data-bs-toggle="modal"
                    data-bs-target="#detailModal{{ $item->id }}">
                <i class="fas fa-eye me-1"></i> Detail
            </button>

            <!-- Tombol Feedback -->
            <button type="button" class="btn btn-feedback btn-action"
                    data-bs-toggle="modal"
                    data-bs-target="#feedbackModal{{ $item->id }}">
                <i class="fas fa-comment me-1"></i> Feedback
            </button>
        </div>

        <!-- Modal Detail -->
        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailModalLabel{{ $item->id }}">Detail Aspirasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-section">
                                    <h6 style="color: #2c3e50; font-weight: 600; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 2px solid #e9ecef;">Informasi Siswa</h6>
                                    <p><strong>NISN:</strong> {{ $item->inputAspirasi->nisn ?? '-' }}</p>
                                    <p><strong>Nama:</strong> {{ $item->inputAspirasi->siswa->nama ?? '-' }}</p>
                                    <p><strong>Kelas:</strong> {{ $item->inputAspirasi->siswa->kelas ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-section">
                                    <h6 style="color: #2c3e50; font-weight: 600; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 2px solid #e9ecef;">Informasi Aspirasi</h6>
                                    <p><strong>Kategori:</strong> <span class="badge bg-light text-dark">{{ $item->kategori->nama_kategori ?? '-' }}</span></p>
                                    <p><strong>Lokasi:</strong> {{ $item->inputAspirasi->lokasi ?? '-' }}</p>
                                    <p><strong>Status:</strong> <span class="badge bg-warning badge-status">{{ $item->status }}</span></p>
                                    <p><strong>Tanggal:</strong> <span style="color: #6c757d;">{{ $item->created_at->format('d/m/Y H:i') }}</span></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="aspirasi-section mb-4">
                            <h6 style="color: #2c3e50; font-weight: 600; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 2px solid #e9ecef;">Isi Aspirasi</h6>
                            <div class="alert alert-secondary">
                                {{ $item->aspirasi }}
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 8px 20px; border-radius: 6px;">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Feedback -->
        <div class="modal fade" id="feedbackModal{{ $item->id }}" tabindex="-1" aria-labelledby="feedbackModalLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('admin.aspirasi.feedbackStore', $item->id) }}" method="POST" onsubmit="return validateFeedbackForm(this)">
                        @csrf
                        <!-- @method('POST') -->
                        <div class="modal-header">
                            <h5 class="modal-title" id="feedbackModalLabel{{ $item->id }}">Beri Feedback</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="info-summary mb-4 p-3" style="background-color: #f8f9fa; border-radius: 8px;">
                                <p class="mb-2"><strong>NISN:</strong> {{ $item->inputAspirasi->nisn ?? '-' }}</p>
                                <p class="mb-2"><strong>Nama:</strong> {{ $item->inputAspirasi->siswa->nama ?? '-' }}</p>
                                <p class="mb-2"><strong>Kategori:</strong> {{ $item->kategori->nama_kategori ?? '-' }}</p>
                                <p class="mb-0"><strong>Lokasi:</strong> {{ $item->inputAspirasi->lokasi ?? '-' }}</p>
                            </div>
                            
                            <div class="mb-4">
                                <p><strong>Aspirasi:</strong></p>
                                <div class="alert alert-secondary">
                                    {{ $item->aspirasi }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="proses" {{ $item->status == 'proses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="selesai" {{ $item->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Feedback</label>
                                <textarea name="isi" class="form-control" rows="4" placeholder="Tulis feedback di sini...">{{ old('isi') }}</textarea>
                                <small class="text-danger feedback-error" style="display: none;">Feedback tidak boleh kosong!</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" style="padding: 8px 25px; border-radius: 6px;">Simpan Feedback</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 8px 20px; border-radius: 6px;">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="8" class="empty-state">
        <div style="padding: 50px 20px;">
            <i class="fas fa-inbox" style="font-size: 3rem; color: #dee2e6; margin-bottom: 15px;"></i>
            <h5 style="color: #6c757d; margin-bottom: 10px;">Tidak ada aspirasi menunggu</h5>
            <p style="color: #adb5bd;">Belum ada aspirasi yang memerlukan tindakan.</p>
        </div>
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

        {{-- Footer --}}
        @include('layouts.footer')

    </div>
</div>

{{-- JS --}}
<script src="{{ asset('assets/js/scripts.js') }}"></script>
<!-- Font Awesome untuk icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

{{-- Script untuk validasi form feedback --}}
<script>
function validateFeedbackForm(form) {
    var feedbackText = form.querySelector('textarea[name="isi"]').value.trim();
    var errorElement = form.querySelector('.feedback-error');
    
    if (feedbackText === '') {
        errorElement.style.display = 'block';
        // Tambahkan class is-invalid ke textarea
        form.querySelector('textarea[name="isi"]').classList.add('is-invalid');
        
        // Sembunyikan pesan error setelah 3 detik
        setTimeout(function() {
            errorElement.style.display = 'none';
            form.querySelector('textarea[name="isi"]').classList.remove('is-invalid');
        }, 3000);
        
        return false; // Mencegah form submit
    }
    
    return true; // Izinkan form submit
}

// Hapus pesan error saat user mulai mengetik
document.querySelectorAll('textarea[name="isi"]').forEach(function(textarea) {
    textarea.addEventListener('input', function() {
        this.classList.remove('is-invalid');
        var errorElement = this.closest('form').querySelector('.feedback-error');
        if (errorElement) {
            errorElement.style.display = 'none';
        }
    });
});
</script>

</body>
</html>