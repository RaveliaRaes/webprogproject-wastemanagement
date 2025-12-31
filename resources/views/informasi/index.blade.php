@extends('layouts.app')

@section('title', 'Informasi Sampah')
@section('content')
<div class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 class="display-5 fw-bold">Informasi Pengelolaan Sampah</h1>
                <p class="lead">Pahami, pilah, dan kelola sampah dengan bijak</p>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12 mb-4">
                <h2 class="fw-bold border-bottom pb-3">Prinsip 3R dalam Pengelolaan Sampah</h2>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card card-hover h-100 border-0 shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-dash-circle display-4 text-danger"></i>
                        </div>
                        <h3 class="card-title">Reduce</h3>
                        <h5 class="text-muted">Mengurangi</h5>
                        <p class="card-text mt-3">Mengurangi jumlah sampah yang dihasilkan dengan menggunakan produk secara efisien dan menghindari pemborosan.</p>
                        <div class="mt-3">
                            <h6>Contoh Penerapan:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check me-2"></i>Membawa tas belanja sendiri</li>
                                <li><i class="bi bi-check me-2"></i>Mengurangi penggunaan plastik sekali pakai</li>
                                <li><i class="bi bi-check me-2"></i>Memilih produk dengan kemasan minimal</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card card-hover h-100 border-0 shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-arrow-repeat display-4 text-warning"></i>
                        </div>
                        <h3 class="card-title">Reuse</h3>
                        <h5 class="text-muted">Menggunakan Kembali</h5>
                        <p class="card-text mt-3">Menggunakan kembali barang-barang yang masih bisa dipakai sebelum akhirnya menjadi sampah.</p>
                        <div class="mt-3">
                            <h6>Contoh Penerapan:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check me-2"></i>Menggunakan botol minum isi ulang</li>
                                <li><i class="bi bi-check me-2"></i>Mendonasikan baju bekas yang masih layak</li>
                                <li><i class="bi bi-check me-2"></i>Menggunakan kertas kedua sisi</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card card-hover h-100 border-0 shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-recycle display-4 text-success"></i>
                        </div>
                        <h3 class="card-title">Recycle</h3>
                        <h5 class="text-muted">Mendaur Ulang</h5>
                        <p class="card-text mt-3">Mengolah sampah menjadi bahan baku atau produk baru yang bermanfaat.</p>
                        <div class="mt-3">
                            <h6>Contoh Penerapan:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check me-2"></i>Memisahkan sampah organik dan anorganik</li>
                                <li><i class="bi bi-check me-2"></i>Membawa sampah daur ulang ke bank sampah</li>
                                <li><i class="bi bi-check me-2"></i>Membuat kompos dari sampah organik</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12 mb-4">
                <h2 class="fw-bold border-bottom pb-3">Jenis-Jenis Sampah</h2>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-success">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-flower1 me-2"></i>Sampah Organik</h4>
                    </div>
                    <div class="card-body">
                        <p>Sampah yang berasal dari makhluk hidup dan dapat terurai secara alami.</p>
                        <h6>Contoh:</h6>
                        <div class="row">
                            <div class="col-6">
                                <ul>
                                    <li>Sisa makanan</li>
                                    <li>Daun dan ranting</li>
                                    <li>Kulit buah</li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul>
                                    <li>Sayuran busuk</li>
                                    <li>Kertas basah</li>
                                    <li>Bangkai hewan</li>
                                </ul>
                            </div>
                        </div>
                        <div class="alert alert-success mt-3">
                            <strong>Penanganan:</strong> Dapat diolah menjadi kompos atau biogas
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-warning">
                    <div class="card-header bg-warning">
                        <h4 class="mb-0"><i class="bi bi-plastic me-2"></i>Sampah Anorganik</h4>
                    </div>
                    <div class="card-body">
                        <p>Sampah yang tidak mudah terurai dan membutuhkan waktu lama untuk terurai secara alami.</p>
                        <h6>Contoh:</h6>
                        <div class="row">
                            <div class="col-6">
                                <ul>
                                    <li>Plastik kemasan</li>
                                    <li>Botol kaca</li>
                                    <li>Kaleng minuman</li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul>
                                    <li>Karet ban</li>
                                    <li>Styrofoam</li>
                                    <li>Kain sintetis</li>
                                </ul>
                            </div>
                        </div>
                        <div class="alert alert-warning mt-3">
                            <strong>Penanganan:</strong> Dapat didaur ulang atau digunakan kembali
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-danger">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Sampah B3</h4>
                    </div>
                    <div class="card-body">
                        <p>Sampah Bahan Berbahaya dan Beracun yang memerlukan penanganan khusus.</p>
                        <h6>Contoh:</h6>
                        <div class="row">
                            <div class="col-6">
                                <ul>
                                    <li>Baterai bekas</li>
                                    <li>Lampu neon</li>
                                    <li>Obat kadaluarsa</li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul>
                                    <li>Termometer rusak</li>
                                    <li>Pestisida</li>
                                    <li>Cat dan thinner</li>
                                </ul>
                            </div>
                        </div>
                        <div class="alert alert-danger mt-3">
                            <strong>Penanganan:</strong> Harus dibawa ke tempat pembuangan khusus B3
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-info">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0"><i class="bi bi-trash me-2"></i>Sampah Campuran</h4>
                    </div>
                    <div class="card-body">
                        <p>Sampah yang terdiri dari campuran berbagai jenis sampah dan belum dipilah.</p>
                        <h6>Karakteristik:</h6>
                        <ul>
                            <li>Sulit untuk didaur ulang</li>
                            <li>Memerlukan pemilahan manual</li>
                            <li>Nilai ekonomis rendah</li>
                            <li>Rentan menimbulkan bau dan penyakit</li>
                        </ul>
                        <div class="alert alert-info mt-3">
                            <strong>Solusi:</strong> Lakukan pemilahan dari sumbernya (rumah tangga)
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 mb-4">
                <h2 class="fw-bold border-bottom pb-3">Tips Pemilahan Sampah yang Benar</h2>
            </div>
            
            <div class="col-md-6">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5><i class="bi bi-1-circle text-primary me-2"></i>Siapkan Tempat Sampah Terpisah</h5>
                        <p>Gunakan minimal 3 tempat sampah dengan warna berbeda:</p>
                        <ul>
                            <li><span class="badge bg-success">Hijau</span> untuk sampah organik</li>
                            <li><span class="badge bg-warning text-dark">Kuning</span> untuk sampah anorganik</li>
                            <li><span class="badge bg-danger">Merah</span> untuk sampah B3</li>
                        </ul>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5><i class="bi bi-2-circle text-primary me-2"></i>Bersihkan Sebelum Dibuang</h5>
                        <p>Cuci bersih kemasan makanan/minuman sebelum dibuang ke tempat sampah anorganik. Ini mencegah bau dan memudahkan proses daur ulang.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5><i class="bi bi-3-circle text-primary me-2"></i>Kumpulkan Sampah Daur Ulang</h5>
                        <p>Kumpulkan sampah anorganik seperti plastik, kertas, dan kaleng, lalu bawa ke bank sampah atau pengepul untuk ditukar dengan uang atau barang kebutuhan.</p>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5><i class="bi bi-4-circle text-primary me-2"></i>Edukasi Keluarga</h5>
                        <p>Ajak seluruh anggota keluarga untuk memahami pentingnya pemilahan sampah. Buat aturan sederhana dan jadwalkan pengangkutan sampah secara teratur.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection