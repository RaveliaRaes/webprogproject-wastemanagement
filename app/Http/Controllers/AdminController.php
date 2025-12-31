<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    //Dashboard Admin

    public function dashboard(Request $request)
    {
        $query = Laporan::query();

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan jenis sampah
        if ($request->filled('jenis_sampah')) {
            $query->where('jenis_sampah', $request->jenis_sampah);
        }

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pelapor', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Urutkan berdasarkan terbaru
        $query->orderBy('created_at', 'desc');

        $laporans = $query->paginate(10);

        // Statistik
        $totalLaporan = Laporan::count();
        $laporanMenunggu = Laporan::where('status', 'dilaporkan')->count();
        $laporanDiproses = Laporan::where('status', 'diproses')->count();
        $laporanSelesai = Laporan::where('status', 'selesai')->count();

        return view('admin.dashboard', compact(
            'laporans', 
            'totalLaporan', 
            'laporanMenunggu', 
            'laporanDiproses', 
            'laporanSelesai'
        ));
    }

    // Update status laporan
    public function updateStatus(Request $request, Laporan $laporan)
    {
        $request->validate([
            'status' => 'required|in:dilaporkan,diproses,selesai',
        ]);

        $laporan->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }
}