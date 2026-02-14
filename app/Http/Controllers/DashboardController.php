<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\UnitKerjaPemilik;
use App\Models\LembagaKalibrasi;
use App\Models\MonPeralatan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Total barang (semua yang ada di tabel barang sekarang)
        $totalAsetKeseluruhan = Barang::count();

        // Total aset aktif (monitoring status 'Terpakai')
        $totalAsetAktif = MonPeralatan::where('status', 'Terpakai')->count();

        // Hitung data
        $totalBarang = Barang::count();
        $totalUnit = UnitKerjaPemilik::count();
        $totalMonitoring = MonPeralatan::count();
        $totalUser = User::count();
        $totalLembagaKalibrasi = LembagaKalibrasi::count();

        // Barang terbaru - ✅ AMBIL 5 SAJA dengan relasi monitoring
        $barangTerbaru = Barang::with('monitoring')
            ->latest()
            ->take(5) // ✅ Ubah dari 7 jadi 5
            ->get();

        return view('dashboard', compact(
            'totalBarang',
            'totalUnit',
            'totalMonitoring',
            'totalUser',
            'totalLembagaKalibrasi',
            'totalAsetAktif',
            'totalAsetKeseluruhan',
            'barangTerbaru'
        ));
    }
}