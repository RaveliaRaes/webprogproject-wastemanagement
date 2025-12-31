<?php

namespace Database\Seeders;

use App\Models\Laporan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LaporanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $laporans = [
            // Laporan dengan status "dilaporkan"
            [
                'nama_pelapor' => 'Budi Santoso',
                'email_pelapor' => 'budi.santoso@gmail.com',
                'lokasi' => 'Jl. Sudirman No. 45, depan Bank Mandiri, Jakarta Pusat',
                'deskripsi' => 'Tumpukan sampah plastik dan kardus menutupi trotoar. Sudah lebih dari 3 hari tidak dibersihkan dan mulai menimbulkan bau tidak sedap.',
                'jenis_sampah' => 'anorganik',
                'status' => 'dilaporkan',
                'created_at' => now()->subDays(2),
            ],
            [
                'nama_pelapor' => 'Sari Dewi',
                'email_pelapor' => 'sari.dewi@yahoo.com',
                'lokasi' => 'Gang Mawar No. 12, RT 05/RW 03, Kelurahan Cempaka Putih',
                'deskripsi' => 'Sampah rumah tangga menumpuk di pinggir jalan karena truk sampah tidak lewat selama 5 hari. Banyak lalat dan berpotensi penyakit.',
                'jenis_sampah' => 'campuran',
                'status' => 'dilaporkan',
                'created_at' => now()->subDays(1),
            ],
            [
                'nama_pelapor' => 'Ahmad Rizki',
                'email_pelapor' => 'ahmad.rizki@outlook.com',
                'lokasi' => 'Taman Kota Medan Merdeka, dekat air mancur',
                'deskripsi' => 'Banyak sampah botol plastik dan kemasan makanan berserakan di sekitar taman. Pengunjung tidak membuang sampah pada tempatnya.',
                'jenis_sampah' => 'anorganik',
                'status' => 'dilaporkan',
                'created_at' => now()->subHours(6),
            ],
            [
                'nama_pelapor' => 'Linda Wijaya',
                'lokasi' => 'Pasar Pagi Jatinegara, lorong belakang penjual sayur',
                'deskripsi' => 'Sampah sayuran dan buah-buahan busuk menumpuk. Sudah mulai membusuk dan mengeluarkan bau sangat menyengat. Perlu segera dibersihkan.',
                'jenis_sampah' => 'organik',
                'status' => 'dilaporkan',
                'created_at' => now()->subHours(12),
            ],

            // Laporan dengan status "diproses"
            [
                'nama_pelapor' => 'Rudi Hartono',
                'email_pelapor' => 'rudi.hartono@company.com',
                'lokasi' => 'Jl. Gatot Subroto Km 5, depan gedung perkantoran',
                'deskripsi' => 'Tumpukan sampah konstruksi menghalangi jalan masuk. Terdapat papan kayu, seng, dan material bangunan lain yang dibuang sembarangan.',
                'jenis_sampah' => 'anorganik',
                'status' => 'diproses',
                'created_at' => now()->subDays(3),
            ],
            [
                'nama_pelapor' => 'Maya Sari',
                'email_pelapor' => 'maya.sari@gmail.com',
                'lokasi' => 'Sungai Ciliwung, daerah Tebet, dekat jembatan',
                'deskripsi' => 'Banyak sampah plastik mengapung di sungai dan tersangkut di pepohonan. Perlu pembersihan segera sebelum menyumbat aliran air.',
                'jenis_sampah' => 'anorganik',
                'status' => 'diproses',
                'created_at' => now()->subDays(2),
            ],
            [
                'nama_pelapor' => 'Joko Prasetyo',
                'lokasi' => 'Rumah Sakit Umum Daerah, area parkir belakang',
                'deskripsi' => 'Ditemukan sampah medis seperti masker dan sarung tangan berserakan. Berpotensi menularkan penyakit jika tidak ditangani dengan benar.',
                'jenis_sampah' => 'b3',
                'status' => 'diproses',
                'created_at' => now()->subDays(1),
            ],

            // Laporan dengan status "selesai"
            [
                'nama_pelapor' => 'Dewi Lestari',
                'email_pelapor' => 'dewi.lestari@university.ac.id',
                'lokasi' => 'Kampus Universitas Indonesia, depan perpustakaan',
                'deskripsi' => 'Sampah kertas dan plastik menumpuk setelah acara seminar. Sudah dilaporkan kemarin dan sekarang sudah bersih.',
                'jenis_sampah' => 'campuran',
                'status' => 'selesai',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(4),
            ],
            [
                'nama_pelapor' => 'Hendra Gunawan',
                'lokasi' => 'Jl. Thamrin No. 10, depan mall',
                'deskripsi' => 'Tumpukan sampah dari pedagang kaki lima yang berjualan di malam hari. Sudah dibersihkan oleh petugas kebersihan.',
                'jenis_sampah' => 'organik',
                'status' => 'selesai',
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(6),
            ],
            [
                'nama_pelapor' => 'Ani Susanti',
                'email_pelapor' => 'ani.susanti@school.sch.id',
                'lokasi' => 'SDN 01 Jakarta, halaman sekolah',
                'deskripsi' => 'Sampah daun kering dan ranting menumpuk setelah pemangkasan pohon. Sudah dibersihkan dan dijadikan kompos.',
                'jenis_sampah' => 'organik',
                'status' => 'selesai',
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(9),
            ],
            [
                'nama_pelapor' => 'Bambang Sugiono',
                'lokasi' => 'Perumahan Griya Asri, blok C no 15',
                'deskripsi' => 'Sampah rumah tangga menumpuk karena kontainer penuh. Sudah dilaporkan dan sekarang kontainer sudah diganti.',
                'jenis_sampah' => 'campuran',
                'status' => 'selesai',
                'created_at' => now()->subDays(14),
                'updated_at' => now()->subDays(13),
            ],
            [
                'nama_pelapor' => 'Citra Melati',
                'email_pelapor' => 'citra.melati@creative.com',
                'lokasi' => 'Taman Bacaan Masyarakat, daerah Palmerah',
                'deskripsi' => 'Sampah buku rusak dan kertas bekas dari perpustakaan. Sudah didaur ulang oleh bank sampah setempat.',
                'jenis_sampah' => 'anorganik',
                'status' => 'selesai',
                'created_at' => now()->subDays(20),
                'updated_at' => now()->subDays(19),
            ],
        ];

        foreach ($laporans as $laporan) {
            Laporan::create($laporan);
        }

        $this->command->info('Data dummy laporan berhasil ditambahkan!');
    }
}