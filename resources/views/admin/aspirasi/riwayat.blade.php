<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Aspirasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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

        /* STYLE YANG SAMA DENGAN FILE FEEDBACK */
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
        
        .aspirasi-content-cell {
            max-width: 250px;
            word-wrap: break-word;
            line-height: 1.5;
        }
        
        .feedback-content-cell {
            max-width: 300px;
            word-wrap: break-word;
        }
        
        .alert-secondary {
            background-color: #f8f9fa;
            border-left: 4px solid #6c757d;
            border-radius: 6px;
            padding: 12px;
            margin: 5px 0;
            font-size: 0.9rem;
        }
        
        .empty-state {
            padding: 40px 20px;
            text-align: center;
            color: #6c757d;
        }
        
        .empty-state td {
            border: none;
        }
        
        .feedback-summary {
            max-height: 150px;
            overflow-y: auto;
            padding-right: 5px;
        }
        
        .feedback-summary::-webkit-scrollbar {
            width: 5px;
        }
        
        .feedback-summary::-webkit-scrollbar-thumb {
            background-color: #adb5bd;
            border-radius: 10px;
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
            
            .aspirasi-content-cell,
            .feedback-content-cell {
                max-width: 150px;
            }
        }
        
        .info-summary {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }
        
        /* STYLE KHUSUS UNTUK RIWAYAT */
        .badge-kategori {
            background-color: #f8f9fa;
            color: #495057;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.85rem;
            border: 1px solid #dee2e6;
        }
        
        .tanggal-cell {
            color: #6c757d;
            font-size: 0.9rem;
            white-space: nowrap;
        }
        
        .text-muted-small {
            color: #6c757d;
            font-size: 0.85rem;
            font-style: italic;
        }
        
        .success-alert {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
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
            <div class="container-fluid px-4 mt-4">
                <h4 class="mb-3" style="color: #2c3e50; font-weight: 600;">Riwayat Aspirasi (Selesai)</h4>

                @if(session('success'))
                    <div class="alert success-alert alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card" style="border: none; box-shadow: 0 2px 15px rgba(0,0,0,0.08); border-radius: 10px;">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover feedback-table mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>NISN</th>
                                        <th>Nama</th>
                                        <th>Kategori</th>
                                        <th>Aspirasi</th>
                                        <th>Feedback</th>
                                        <th>Tanggal Selesai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse($aspirasi as $item)
                                <tr>
                                    <td><strong>{{ $loop->iteration }}</strong></td>
                                    <td>{{ $item->inputAspirasi->nisn ?? '-' }}</td>
                                    <td><strong>{{ $item->inputAspirasi->siswa->nama ?? '-' }}</strong></td>
                                    <td><span class="badge-kategori">{{ $item->kategori->nama_kategori ?? '-' }}</span></td>
                                    <td class="aspirasi-content-cell">{{ $item->aspirasi }}</td>
                                    <td class="feedback-content-cell">
                                        <div class="feedback-summary">
                                            @forelse($item->feedback as $fb)
                                                <div class="alert alert-secondary">
                                                    {{ $fb->isi }} <br>
                                                    <small class="text-muted">oleh Admin</small>
                                                </div>
                                            @empty
                                                <span class="text-muted-small">Belum ada feedback</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td class="tanggal-cell">{{ $item->updated_at->format('d-m-Y H:i') }}</td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="empty-state">
                                            <div style="padding: 50px 20px;">
                                                <i class="fas fa-inbox" style="font-size: 3rem; color: #dee2e6; margin-bottom: 15px;"></i>
                                                <h5 style="color: #6c757d; margin-bottom: 10px;">Belum ada aspirasi selesai</h5>
                                                <p style="color: #adb5bd;">Belum ada aspirasi yang telah diselesaikan.</p>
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

<!-- Bootstrap JS -->
<script src="{{ asset('assets/js/scripts.js') }}"></script>
<!-- Font Awesome untuk icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>