@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('content')
<div class="py-4">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="fw-bold">Dashboard Admin</h1>
                <p class="text-muted">Kelola laporan sampah dari masyarakat</p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Total Laporan</h6>
                                <h2 class="mb-0">{{ $totalLaporan }}</h2>
                            </div>
                            <i class="bi bi-flag display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-warning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Menunggu</h6>
                                <h2 class="mb-0">{{ $laporanMenunggu }}</h2>
                            </div>
                            <i class="bi bi-clock display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Diproses</h6>
                                <h2 class="mb-0">{{ $laporanDiproses }}</h2>
                            </div>
                            <i class="bi bi-gear display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title">Selesai</h6>
                                <h2 class="mb-0">{{ $laporanSelesai }}</h2>
                            </div>
                            <i class="bi bi-check-circle display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="dilaporkan" {{ request('status') == 'dilaporkan' ? 'selected' : '' }}>Dilaporkan</option>
                            <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="jenis_sampah" class="form-label">Jenis Sampah</label>
                        <select name="jenis_sampah" id="jenis_sampah" class="form-select">
                            <option value="">Semua Jenis</option>
                            <option value="organik" {{ request('jenis_sampah') == 'organik' ? 'selected' : '' }}>Organik</option>
                            <option value="anorganik" {{ request('jenis_sampah') == 'anorganik' ? 'selected' : '' }}>Anorganik</option>
                            <option value="b3" {{ request('jenis_sampah') == 'b3' ? 'selected' : '' }}>B3</option>
                            <option value="campuran" {{ request('jenis_sampah') == 'campuran' ? 'selected' : '' }}>Campuran</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label for="search" class="form-label">Pencarian</label>
                        <input type="text" name="search" id="search" class="form-control" 
                               placeholder="Cari berdasarkan nama atau lokasi..." value="{{ request('search') }}">
                    </div>
                    
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-2"></i>Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Daftar Laporan Sampah</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Pelapor</th>
                                <th>Lokasi</th>
                                <th>Jenis</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Status</th>
                                <th>Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($laporans as $laporan)
                            <tr>
                                <td>#{{ $laporan->id }}</td>
                                <td>
                                    <strong>{{ $laporan->nama_pelapor }}</strong><br>
                                    <small class="text-muted">{{ $laporan->email_pelapor ?? '-' }}</small>
                                </td>
                                <td>{{ Str::limit($laporan->lokasi, 30) }}</td>
                                <td>
                                    @php
                                        $jenisColors = [
                                            'organik' => 'success',
                                            'anorganik' => 'warning',
                                            'b3' => 'danger',
                                            'campuran' => 'info'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $jenisColors[$laporan->jenis_sampah] ?? 'secondary' }}">
                                        {{ ucfirst($laporan->jenis_sampah) }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($laporan->deskripsi, 50) }}</td>
                                <td>
                                    @if($laporan->foto)
                                        <button type="button" class="btn btn-sm btn-outline-primary" 
                                                data-bs-toggle="modal" data-bs-target="#fotoModal{{ $laporan->id }}">
                                            <i class="bi bi-image"></i> Lihat
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.update-status', $laporan) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm status-select" 
                                                onchange="this.form.submit()" style="width: auto;">
                                            <option value="dilaporkan" {{ $laporan->status == 'dilaporkan' ? 'selected' : '' }}>Dilaporkan</option>
                                            <option value="diproses" {{ $laporan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="selesai" {{ $laporan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                    </form>
                                </td>
                                <td>{{ $laporan->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info" 
                                            data-bs-toggle="modal" data-bs-target="#detailModal{{ $laporan->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="detailModal{{ $laporan->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detail Laporan #{{ $laporan->id }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>Data Pelapor</h6>
                                                    <p><strong>Nama:</strong> {{ $laporan->nama_pelapor }}</p>
                                                    <p><strong>Email:</strong> {{ $laporan->email_pelapor ?? '-' }}</p>
                                                    <p><strong>Tanggal Lapor:</strong> {{ $laporan->created_at->format('d F Y H:i') }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Lokasi Sampah</h6>
                                                    <p><strong>Alamat:</strong> {{ $laporan->lokasi }}</p>
                                                    <p><strong>Jenis Sampah:</strong> 
                                                        <span class="badge bg-{{ $jenisColors[$laporan->jenis_sampah] ?? 'secondary' }}">
                                                            {{ ucfirst($laporan->jenis_sampah) }}
                                                        </span>
                                                    </p>
                                                    <p><strong>Status:</strong> 
                                                        <span class="badge 
                                                            @if($laporan->status == 'dilaporkan') bg-warning text-dark
                                                            @elseif($laporan->status == 'diproses') bg-info
                                                            @elseif($laporan->status == 'selesai') bg-success
                                                            @endif">
                                                            {{ ucfirst($laporan->status) }}
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                            <hr>
                                            <h6>Deskripsi Lengkap</h6>
                                            <p>{{ $laporan->deskripsi }}</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($laporan->foto)
                            <div class="modal fade" id="fotoModal{{ $laporan->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Foto Laporan #{{ $laporan->id }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <img src="{{ asset('storage/foto_laporan/' . $laporan->foto) }}" 
                                                 class="img-fluid" alt="Foto Laporan">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="bi bi-inbox display-4 text-muted"></i>
                                    <p class="mt-2">Tidak ada laporan ditemukan</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                {{ $laporans->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .status-select {
        min-width: 120px;
        display: inline-block;
    }
    
    .table th {
        font-weight: 600;
        color: #495057;
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
    }
    
    .modal-img {
        max-height: 400px;
        object-fit: contain;
    }
</style>
@endpush

@push('scripts')
<script>
    document.getElementById('status').addEventListener('change', function() {
        if(this.value) {
            this.form.submit();
        }
    });
    
    document.getElementById('jenis_sampah').addEventListener('change', function() {
        if(this.value) {
            this.form.submit();
        }
    });
</script>
@endpush