<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Aspirasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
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

        /* STYLE YANG SAMA DENGAN FILE SEBELUMNYA UNTUK KONSISTENSI */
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
        
        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            border-radius: 6px;
            font-weight: 500;
            padding: 8px 20px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        
        .btn-success:hover {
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
        
        .empty-state {
            padding: 40px 20px;
            text-align: center;
            color: #6c757d;
        }
        
        .empty-state td {
            border: none;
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
        }
        
        /* STYLE KHUSUS UNTUK LAPORAN ASPIRASI (CARD VIEW) - 4 PER BARIS */
        .aspirasi-card {
            border-radius: 10px;
            border: none;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            transition: all 0.3s ease;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .aspirasi-card:hover {
            box-shadow: 0 5px 18px rgba(0,0,0,0.12);
            transform: translateY(-3px);
        }
        
        .aspirasi-header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 12px 15px;
            border-radius: 10px 10px 0 0;
        }
        
        .aspirasi-content {
            padding: 12px 15px;
            line-height: 1.5;
            color: #495057;
            flex-grow: 1;
            min-height: 80px;
            max-height: 120px;
            overflow-y: auto;
            font-size: 0.9rem;
        }
        
        .aspirasi-content::-webkit-scrollbar {
            width: 4px;
        }
        
        .aspirasi-content::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .aspirasi-content::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        
        .aspirasi-content::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        .aspirasi-footer {
            background-color: #f8f9fa;
            padding: 10px 15px;
            border-top: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .status-badge {
            font-size: 0.7rem;
            padding: 3px 8px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .btn-detail {
            background-color: #007bff;
            border-color: #007bff;
            color: white;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 0.75rem;
            font-weight: 500;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-detail:hover {
            background-color: #0069d9;
            border-color: #0062cc;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        
        .card-category {
            background-color: rgba(255,255,255,0.2);
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 500;
            border: none;
            display: inline-block;
            margin-top: 5px;
        }
        
        .aspirasi-id {
            background-color: rgba(255,255,255,0.2);
            color: white;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-family: monospace;
        }
        
        .feedback-count {
            background-color: #e9ecef;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 0.7rem;
            color: #6c757d;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }
        
        .feedback-count i {
            color: #6c757d;
            font-size: 0.7rem;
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
            padding: 12px;
            margin: 8px 0;
        }
        
        h4 {
            color: #2c3e50;
            font-weight: 600;
        }
        
        .text-muted {
            color: #6c757d !important;
        }
        
        .badge-warning {
            background-color: #ffc107;
            color: #212529;
        }
        
        .badge-primary {
            background-color: #007bff;
            color: white;
        }
        
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        
        .badge-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .info-section {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #007bff;
        }

        /* Grid system untuk 4 card per baris */
        .col-lg-3 {
            flex: 0 0 auto;
            width: 25%;
        }

        /* Responsive breakpoints */
        @media (max-width: 1200px) {
            .col-lg-3 {
                width: 33.333%;
            }
        }

        @media (max-width: 992px) {
            .col-lg-3 {
                width: 50%;
            }
        }

        @media (max-width: 576px) {
            .col-lg-3 {
                width: 100%;
            }
        }

        /* Info siswa di header card */
        .student-info {
            font-size: 0.75rem;
            opacity: 0.9;
            margin-top: 3px;
        }

        .student-info i {
            font-size: 0.7rem;
            margin-right: 2px;
        }

        /* Nama siswa */
        .student-name {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 150px;
        }

        /* Container untuk header bagian kanan */
        .header-right {
            text-align: right;
        }

        /* Layout untuk card */
        .row {
            margin-right: -10px;
            margin-left: -10px;
        }

        .col-lg-3 {
            padding-right: 10px;
            padding-left: 10px;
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">Laporan Semua Aspirasi</h4>
                    <div>
                        <!-- TOMBOL EKSPOR PDF SEMUA DATA -->
                        <a href="{{ route('admin.laporan.exportAllPdf') }}" class="btn btn-success me-2">
                            <i class="bi bi-file-pdf me-1"></i> Ekspor PDF
                        </a>
                        <span class="text-muted" style="background-color: #f8f9fa; padding: 6px 15px; border-radius: 20px; font-weight: 500;">
                            {{ count($aspirasi) }} aspirasi ditemukan
                        </span>
                    </div>
                </div>

                <div class="row">
                    @forelse($aspirasi as $item)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="card aspirasi-card">
                            <div class="aspirasi-header">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div style="max-width: 65%;">
                                        <div class="student-name" title="{{ $item->inputAspirasi->siswa->nama ?? 'Tidak ada nama' }}">
                                            {{ $item->inputAspirasi->siswa->nama ?? '-' }}
                                        </div>
                                        <div class="student-info">
                                            <i class="bi bi-person-badge"></i>
                                            {{ $item->inputAspirasi->nisn ?? '-' }}
                                        </div>
                                        <span class="card-category">
                                            <i class="bi bi-tag me-1"></i>
                                            {{ $item->kategori->nama_kategori ?? '-' }}
                                        </span>
                                    </div>
                                    <div class="header-right">
                                        <span class="aspirasi-id">#{{ $item->id }}</span>
                                        <div class="mt-1">
                                            @if($item->status == 'menunggu')
                                                <span class="badge status-badge bg-warning">Menunggu</span>
                                            @elseif($item->status == 'proses')
                                                <span class="badge status-badge bg-primary">Diproses</span>
                                            @elseif($item->status == 'selesai')
                                                <span class="badge status-badge bg-success">Selesai</span>
                                            @else
                                                <span class="badge status-badge bg-secondary">{{ $item->status }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="aspirasi-content">
                                <p class="mb-0">{{ Str::limit($item->aspirasi, 100) }}</p>
                            </div>
                            
                            <div class="aspirasi-footer">
                                <div class="feedback-count">
                                    <i class="bi bi-chat-left-text"></i>
                                    {{ count($item->feedback) }} balasan
                                </div>
                                <div>
                                    <button type="button"
                                        class="btn-detail"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal{{ $item->id }}"
                                        title="Lihat Detail">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal (TIDAK DIUBAH) -->
                    <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Detail Aspirasi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="info-section">
                                        <h6 style="color: #2c3e50; font-weight: 600; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 2px solid #e9ecef;">Data Siswa</h6>
                                        <p><strong>NISN:</strong> {{ $item->inputAspirasi->nisn ?? '-' }}</p>
                                        <p><strong>Nama:</strong> {{ $item->inputAspirasi->siswa->nama ?? '-' }}</p>
                                        <p><strong>Kategori:</strong> {{ $item->kategori->nama_kategori ?? '-' }}</p>
                                    </div>

                                    <div class="mb-4">
                                        <h6 style="color: #2c3e50; font-weight: 600; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 2px solid #e9ecef;">Aspirasi</h6>
                                        <div class="alert alert-secondary">
                                            {{ $item->aspirasi }}
                                        </div>
                                    </div>

                                    <hr>

                                    <h6 style="color: #2c3e50; font-weight: 600; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 2px solid #e9ecef;">Balasan Feedback Admin</h6>
                                    @forelse($item->feedback as $fb)
                                        <div class="alert alert-info">
                                            {{ $fb->isi }}<br>
                                            <small class="text-muted">
                                                oleh {{ $fb->user->name ?? 'Admin' }}
                                            </small>
                                        </div>
                                    @empty
                                        <span class="text-muted">Belum ada balasan</span>
                                    @endforelse

                                    <hr>
                                        <button type="submit" class="btn btn-primary">
                                            Simpan Feedback
                                        </button>
                                    </form>
                                </div>

                                <div class="modal-footer">
                                    <a href="{{ route('admin.laporan.exportPdf', $item->id) }}"
                                       class="btn btn-danger">
                                        <i class="bi bi-file-pdf me-1"></i> Cetak PDF
                                    </a>

                                    <button type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                        <i class="bi bi-x-lg me-1"></i> Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Modal -->
                    
                    @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #dee2e6; margin-bottom: 15px;"></i>
                            <h5 style="color: #6c757d; margin-bottom: 10px;">Tidak ada data aspirasi</h5>
                            <p class="text-muted" style="color: #adb5bd;">Belum ada aspirasi yang diajukan oleh siswa.</p>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </main>

        @include('layouts.footer')
    </div>
</div>

<script src="{{ asset('assets/js/scripts.js') }}"></script>
</body>
</html>