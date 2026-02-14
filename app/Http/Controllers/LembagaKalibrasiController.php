<?php

namespace App\Http\Controllers;

use App\Models\LembagaKalibrasi;
use Illuminate\Http\Request;

class LembagaKalibrasiController extends Controller
{
    public function index()
    {
        $lembagas = LembagaKalibrasi::all();
        return view('lembaga.index', compact('lembagas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lembaga_id' => 'required|string|max:5|unique:lembaga_kalibrasi,lembaga_id',
            'nama_lembaga' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        LembagaKalibrasi::create($request->all());

        return redirect()->route('lembaga.index')->with('success', 'Lembaga berhasil ditambahkan!');
    }

    public function update(Request $request, LembagaKalibrasi $lembaga)
    {
        $request->validate([
            'nama_lembaga' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $lembaga->update($request->all());

        return redirect()->route('lembaga.index')->with('success', 'Lembaga berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $lembaga = LembagaKalibrasi::findOrFail($id);

        if ($lembaga->monitoring()->count() > 0) {
            return back()->with('error', 'Tidak bisa menghapus lembaga karena masih ada data monitoring terkait.');
        }

        $lembaga->delete();
        return redirect()->route('lembaga.index')->with('success', 'Lembaga berhasil dihapus.');
    }


    public function toggleStatus(LembagaKalibrasi $lembaga)
    {
        $lembaga->status = $lembaga->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $lembaga->save();

        return redirect()->route('lembaga.index')->with('success', 'Status lembaga diperbarui!');
    }
}