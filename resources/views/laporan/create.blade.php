@extends('layouts.app')

@section('title', 'Form Laporan Sampah')
@section('content')
<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow border-0">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-flag me-2"></i>Form Laporan Sampah Liar</h4>
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5 class="mb-3">Data Pelapor</h5>
                                    <div class="mb-3">
                                        <label for="nama_pelapor" class="form-label">Nama Lengkap *</label>
                                        <input type="text" class="form-control @error('nama_pelapor') is-invalid @enderror" 
                                               id="nama_pelapor" name="nama_pelapor" 
                                               value="{{ old('nama_pelapor') }}" required>
                                        @error('nama_pelapor')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="email_pelapor" class="form-label">Email</label>
                                        <input type="email" class="form-control @error('email_pelapor') is-invalid @enderror" 
                                               id="email_pelapor" name="email_pelapor" 
                                               value="{{ old('email_pelapor') }}">
                                        @error('email_pelapor')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Untuk konfirmasi tindak lanjut laporan</small>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <h5 class="mb-3">Lokasi Sampah</h5>
                                    <div class="mb-3">
                                        <label for="lokasi" class="form-label">Lokasi/Alamat *</label>
                                        <input type="text" class="form-control @error('lokasi') is-invalid @enderror" 
                                               id="lokasi" name="lokasi" 
                                               value="{{ old('lokasi') }}" required>
                                        @error('lokasi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Contoh: Jalan Sudirman No. 10, depan Mall XYZ</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="jenis_sampah" class="form-label">Jenis Sampah *</label>
                                        <select class="form-select @error('jenis_sampah') is-invalid @enderror" 
                                                id="jenis_sampah" name="jenis_sampah" required>
                                            <option value="">Pilih Jenis Sampah</option>
                                            <option value="organik" {{ old('jenis_sampah') == 'organik' ? 'selected' : '' }}>Organik</option>
                                            <option value="anorganik" {{ old('jenis_sampah') == 'anorganik' ? 'selected' : '' }}>Anorganik</option>
                                            <option value="b3" {{ old('jenis_sampah') == 'b3' ? 'selected' : '' }}>B3 (Berbahaya)</option>
                                            <option value="campuran" {{ old('jenis_sampah') == 'campuran' ? 'selected' : '' }}>Campuran</option>
                                        </select>
                                        @error('jenis_sampah')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <h5 class="mb-3">Deskripsi Laporan</h5>
                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label">Deskripsi Sampah *</label>
                                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                              id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi') }}</textarea>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Jelaskan kondisi sampah, perkiraan volume, dan dampaknya terhadap lingkungan sekitar</small>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <h5 class="mb-3">Upload Foto (Opsional)</h5>
                                <div class="mb-3">
                                    <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                                           id="foto" name="foto" accept="image/*">
                                    @error('foto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Format: JPG, PNG, maksimal 2MB. Foto akan membantu tim dalam identifikasi.</small>
                                </div>
                                
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <strong>Perhatian:</strong> Pastikan foto yang diambil aman untuk Anda dan tidak melanggar privasi orang lain.
                                </div>
                            </div>
                            
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Data yang Anda kirim akan dikelola dengan rahasia dan hanya digunakan untuk keperluan penanganan sampah.</strong>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-outline-secondary me-md-2">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-send me-2"></i>Kirim Laporan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="card shadow border-0 mt-4">
                    <div class="card-body">
                        <h5><i class="bi bi-question-circle text-primary me-2"></i>Apa yang terjadi setelah laporan dikirim?</h5>
                        <ol class="mt-3">
                            <li class="mb-2">Laporan Anda akan diverifikasi oleh tim kami (maksimal 24 jam)</li>
                            <li class="mb-2">Tim lapangan akan melakukan pengecekan ke lokasi</li>
                            <li class="mb-2">Sampah akan dibersihkan sesuai dengan jenis dan penanganannya</li>
                            <li class="mb-2">Status laporan dapat dilacak melalui email yang Anda berikan</li>
                            <li>Laporan selesai diproses dalam waktu 3-7 hari kerja</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview foto sebelum upload
    document.getElementById('foto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Remove previous preview if exists
                const oldPreview = document.getElementById('foto-preview');
                if (oldPreview) {
                    oldPreview.remove();
                }
                
                // Create preview element
                const previewDiv = document.createElement('div');
                previewDiv.id = 'foto-preview';
                previewDiv.className = 'mt-3';
                previewDiv.innerHTML = `
                    <h6>Preview Foto:</h6>
                    <img src="${e.target.result}" class="img-thumbnail" style="max-width: 300px;">
                    <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeFoto()">
                        <i class="bi bi-trash me-1"></i>Hapus Foto
                    </button>
                `;
                
                document.querySelector('input[name="foto"]').parentNode.appendChild(previewDiv);
            }
            reader.readAsDataURL(file);
        }
    });
    
    function removeFoto() {
        document.getElementById('foto').value = '';
        const preview = document.getElementById('foto-preview');
        if (preview) {
            preview.remove();
        }
    }
</script>
@endpush