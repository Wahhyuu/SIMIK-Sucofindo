<?php

namespace App\Http\Controllers;

use App\Models\MonPeralatan;
use App\Models\Barang;
use App\Models\UnitKerjaPemilik;
use App\Models\LembagaKalibrasi;
use Illuminate\Http\Request;
use App\Exports\MonitoringExport;
use Maatwebsite\Excel\Facades\Excel;

class MonitoringController extends Controller
{
    // Tampilkan semua monitoring
    public function index()
    {
        // Ambil semua monitoring dengan relasi, urutkan terbaru
        $monitorings = MonPeralatan::with(['barang', 'unit', 'lembaga'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $units = UnitKerjaPemilik::all();
        $lembagas = LembagaKalibrasi::all();

        // ✅ Hitung statistik untuk enhanced cards
        $totalMonitoring = $monitorings->count();
        $kondisiBaik = $monitorings->where('kondisi', 'Baik')->count();
        $rusakRingan = $monitorings->where('kondisi', 'Rusak Ringan')->count();
        $rusakBerat = $monitorings->where('kondisi', 'Rusak Berat')->count();

        return view('monitoring.index', compact(
            'monitorings',
            'units',
            'lembagas',
            'totalMonitoring',
            'kondisiBaik',
            'rusakRingan',
            'rusakBerat'
        ));
    }

    // Simpan monitoring baru
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'barang_id' => 'required|exists:barang,id_barang',
                'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
                'status' => 'required|in:Terpakai,Tidak Terpakai',
                'no_sertifikat_kalibrasi' => 'nullable|string|max:255',
                'interval_kalibrasi' => 'nullable|string|max:100',
                'tanggal_kalibrasi' => 'nullable|date',
                'tanggal_berakhir_kalibrasi' => 'nullable|date|after_or_equal:tanggal_kalibrasi',
                'jenis_kalibrasi' => 'nullable|in:Internal,Eksternal',
                'range_kapasitas' => 'nullable|string|max:255',
                'faktor_koreksi' => 'nullable|string|max:255',
                'signifikan' => 'required|in:Ya,Tidak',
                'unit_id' => 'required|exists:unit_kerja_pemilik,unit_id',
                'lembaga_id' => 'required|exists:lembaga_kalibrasi,lembaga_id',
            ], [
                'barang_id.required' => 'Barang wajib dipilih!',
                'kondisi.required' => 'Kondisi wajib dipilih!',
                'status.required' => 'Status wajib dipilih!',
                'signifikan.required' => 'Signifikan wajib dipilih!',
                'unit_id.required' => 'Unit wajib dipilih!',
                'lembaga_id.required' => 'Lembaga Kalibrasi wajib dipilih!',
                'tanggal_berakhir_kalibrasi.after_or_equal' => 'Tanggal berakhir harus sama atau setelah tanggal kalibrasi!',
            ]);

            // Cek apakah barang sudah memiliki monitoring
            $existingMonitoring = MonPeralatan::where('barang_id', $validated['barang_id'])->first();
            if ($existingMonitoring) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', '❌ Barang ini sudah memiliki monitoring!');
            }

            MonPeralatan::create($validated);

            return redirect()->route('monitoring.index')
                ->with('success', '✅ Monitoring berhasil ditambahkan!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', '❌ Validasi gagal! Periksa kembali form Anda.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', '❌ Gagal menambahkan monitoring: ' . $e->getMessage());
        }
    }

    // Update monitoring
    public function update(Request $request, $id_mon)
    {
        try {
            $validated = $request->validate([
                'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
                'status' => 'required|in:Terpakai,Tidak Terpakai',
                'no_sertifikat_kalibrasi' => 'nullable|string|max:255',
                'interval_kalibrasi' => 'nullable|string|max:100',
                'tanggal_kalibrasi' => 'nullable|date',
                'tanggal_berakhir_kalibrasi' => 'nullable|date|after_or_equal:tanggal_kalibrasi',
                'jenis_kalibrasi' => 'nullable|in:Internal,Eksternal',
                'range_kapasitas' => 'nullable|string|max:255',
                'faktor_koreksi' => 'nullable|string|max:255',
                'signifikan' => 'required|in:Ya,Tidak',
                'unit_id' => 'required|exists:unit_kerja_pemilik,unit_id',
                'lembaga_id' => 'required|exists:lembaga_kalibrasi,lembaga_id',
            ], [
                'kondisi.required' => 'Kondisi wajib dipilih!',
                'status.required' => 'Status wajib dipilih!',
                'signifikan.required' => 'Signifikan wajib dipilih!',
                'unit_id.required' => 'Unit wajib dipilih!',
                'lembaga_id.required' => 'Lembaga Kalibrasi wajib dipilih!',
                'tanggal_berakhir_kalibrasi.after_or_equal' => 'Tanggal berakhir harus sama atau setelah tanggal kalibrasi!',
            ]);

            $monitoring = MonPeralatan::findOrFail($id_mon);
            
            // Update hanya field yang divalidasi (tanpa barang_id)
            $monitoring->update($validated);

            return redirect()->route('monitoring.index')
                ->with('success', '✅ Monitoring berhasil diupdate!');
                
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('monitoring.index')
                ->with('error', '❌ Data monitoring tidak ditemukan!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', '❌ Validasi gagal! Periksa kembali form Anda.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', '❌ Gagal mengupdate monitoring: ' . $e->getMessage());
        }
    }

    // Hapus monitoring
    public function destroy($id_mon)
    {
        try {
            $monitoring = MonPeralatan::findOrFail($id_mon);
            $monitoring->delete();

            return redirect()->route('monitoring.index')
                ->with('success', '✅ Monitoring berhasil dihapus!');
                
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('monitoring.index')
                ->with('error', '❌ Data monitoring tidak ditemukan!');
                
        } catch (\Exception $e) {
            return redirect()->route('monitoring.index')
                ->with('error', '❌ Gagal menghapus monitoring: ' . $e->getMessage());
        }
    }

    // Cari barang by tag_number atau serial_number
    public function cariBarang(Request $request)
    {
        try {
            $kode = trim($request->kode_barang);

            if (empty($kode)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Kode barang tidak boleh kosong!'
                ], 400);
            }

            $barang = Barang::where('tag_number', $kode)
                            ->orWhere('serial_number', $kode)
                            ->first();

            if ($barang) {
                // Cek apakah barang sudah ada monitoring
                $existingMonitoring = MonPeralatan::where('barang_id', $barang->id_barang)->first();
                
                if ($existingMonitoring) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Barang "' . $barang->nama_barang . '" sudah memiliki monitoring!'
                    ], 422);
                }

                return response()->json([
                    'status' => true,
                    'barang' => [
                        'id_barang' => $barang->id_barang,
                        'tag_number' => $barang->tag_number,
                        'serial_number' => $barang->serial_number,
                        'nama_barang' => $barang->nama_barang,
                        'merk_tipe' => $barang->merk_tipe,
                    ]
                ]);
            }

            return response()->json([
                'status' => false,
                'message' => 'Barang dengan kode "' . $kode . '" tidak ditemukan!'
            ], 404);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat mencari barang!'
            ], 500);
        }
    }

    // Export data monitoring ke Excel
    public function exportExcel()
    {
        try {
            $filename = 'data-monitoring-' . date('Y-m-d_His') . '.xlsx';
            
            return Excel::download(new MonitoringExport, $filename);
            
        } catch (\Exception $e) {
            return redirect()->route('monitoring.index')
                ->with('error', '❌ Gagal export Excel: ' . $e->getMessage());
        }
    }
}