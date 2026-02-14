<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\UnitKerjaPemilik;
use App\Models\LembagaKalibrasi;
use App\Models\MonPeralatan;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // tampil list
    public function index()
    {
        // Ambil semua barang dengan relasi monitoring, urutkan terbaru
        $barangs = Barang::with('monitoring')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Hitung statistik untuk cards
        $totalBarang = $barangs->count();
        $barangSudahMonitoring = $barangs->filter(function($barang) {
            return $barang->monitoring && $barang->monitoring->count() > 0;
        })->count();
        $barangBelumMonitoring = $totalBarang - $barangSudahMonitoring;
        
        // Hitung barang rusak (dari monitoring)
        $barangRusak = MonPeralatan::whereIn('kondisi', ['Rusak Ringan', 'Rusak Berat'])
            ->distinct('barang_id')
            ->count('barang_id');
        
        // Data untuk modal
        $units = UnitKerjaPemilik::all();
        $lembagas = LembagaKalibrasi::all();

        return view('barang.index', compact(
            'barangs',
            'totalBarang',
            'barangSudahMonitoring',
            'barangBelumMonitoring',
            'barangRusak',
            'units',
            'lembagas'
        ));
    }

    // simpan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'tag_number'    => 'nullable|string|max:100',
            'merk_tipe'     => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'warna'         => 'nullable|string|max:100',
            'ukuran'        => 'nullable|string|max:100',
        ]);

        Barang::create($request->only([
            'nama_barang','tag_number','merk_tipe','serial_number','warna','ukuran'
        ]));

        return redirect()->route('barang.index')->with('success', '✅ Barang berhasil ditambahkan!');
    }

    // update
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'tag_number'    => 'nullable|string|max:100',
            'merk_tipe'     => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'warna'         => 'nullable|string|max:100',
            'ukuran'        => 'nullable|string|max:100',
        ]);

        $barang->update($request->only([
            'nama_barang','tag_number','merk_tipe','serial_number','warna','ukuran'
        ]));

        return redirect()->route('barang.index')->with('success', '✅ Barang berhasil diperbarui!');
    }

    // delete
    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', '✅ Barang berhasil dihapus!');
    }
}