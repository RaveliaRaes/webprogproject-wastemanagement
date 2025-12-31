@extends('layouts.app')

@section('title', 'Beranda')
@section('content')
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold">Lingkungan Bersih, Masa Depan Cerah</h1>
                <p class="lead">Laporkan sampah liar di sekitar Anda dan bantu wujudkan lingkungan yang lebih bersih dan sehat untuk semua.</p>
                <div class="mt-4">
                    <a href="{{ route('laporan.create') }}" class="btn btn-light btn-lg me-3">
                        <i class="bi bi-flag me-2"></i>Lapor Sampah
                    </a>
                    <a href="{{ route('informasi.index') }}" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-info-circle me-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                     alt="Lingkungan Bersih" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Mengapa Melapor Penting?</h2>
            <p class="text-muted">Setiap laporan Anda membantu kami mengambil tindakan cepat</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-hover h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-shield-check display-4 text-success"></i>
                        </div>
                        <h4 class="card-title">Kesehatan Lingkungan</h4>
                        <p class="card-text">Sampah yang tidak dikelola dapat mencemari air, tanah, dan udara yang kita gunakan sehari-hari.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card card-hover h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-people display-4 text-primary"></i>
                        </div>
                        <h4 class="card-title">Kesehatan Masyarakat</h4>
                        <p class="card-text">Tumpukan sampah menjadi sarang penyakit dan dapat menimbulkan berbagai masalah kesehatan.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card card-hover h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-tree display-4 text-warning"></i>
                        </div>
                        <h4 class="card-title">Keindahan Kota</h4>
                        <p class="card-text">Lingkungan yang bersih menciptakan kota yang lebih indah dan nyaman untuk ditinggali.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-light py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-bold">SDG 12: Konsumsi dan Produksi yang Bertanggung Jawab</h2>
                <p>Website ini mendukung Tujuan Pembangunan Berkelanjutan (SDG) nomor 12 dari PBB, khususnya target:</p>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Pengurangan limbah melalui pencegahan, pengurangan, daur ulang, dan penggunaan kembali</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Pengelolaan limbah yang ramah lingkungan</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Pengurangan polusi udara, air, dan tanah</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1575408264798-b50b252663e6?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                     alt="SDG 12" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</div>
@endsection