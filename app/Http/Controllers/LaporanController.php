<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    // menampilkan form laporan
    public function create()
    {
        return view('laporan.create');
    }
    
    // Menyimpan laporan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelapor' => 'required|string|max:255',
            'email_pelapor' => 'nullable|email|max:255',
            'lokasi' => 'required|string|max:500',
            'deskripsi' => 'required|string|min:10',
            'jenis_sampah' => 'required|in:organik,anorganik,b3,campuran',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('foto_laporan', 'public');
            $validated['foto'] = basename($path);
        }

        // Create laporan
        Laporan::create($validated);

        return redirect()->route('laporan.create')
            ->with('success', 'Laporan Anda telah berhasil dikirim. Terima kasih atas kontribusinya!');
    }
}