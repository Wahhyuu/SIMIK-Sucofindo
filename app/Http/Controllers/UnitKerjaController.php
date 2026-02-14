<?php

namespace App\Http\Controllers;

use App\Models\UnitKerjaPemilik;
use Illuminate\Http\Request;

class UnitKerjaController extends Controller
{
    public function index()
    {
        $units = UnitKerjaPemilik::all();
        return view('unit.index', compact('units'));
    }

    public function create()
    {
        return view('unit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_id' => 'required|unique:unit_kerja_pemilik,unit_id|max:3',
            'nama_unit' => 'required',
            'alamat' => 'required',
            'penanggung_jawab' => 'required',
            'no_hp' => 'nullable',
            'email' => 'nullable|email',
        ]);

        UnitKerjaPemilik::create($request->all());

        return redirect()->route('unit.index')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function show(UnitKerjaPemilik $unit)
    {
        return view('unit.show', compact('unit'));
    }

    public function edit(UnitKerjaPemilik $unit)
    {
        return view('unit.edit', compact('unit'));
    }

    public function update(Request $request, UnitKerjaPemilik $unit)
    {
        $request->validate([
            'nama_unit' => 'required',
            'alamat' => 'required',
            'penanggung_jawab' => 'required',
            'no_hp' => 'nullable',
            'email' => 'nullable|email',
        ]);

        $unit->update($request->all());

        return redirect()->route('unit.index')->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroy(UnitKerjaPemilik $unit)
    {
        $unit->delete();
        return redirect()->route('unit.index')->with('success', 'Unit berhasil dihapus.');
    }

    public function toggleStatus(UnitKerjaPemilik $unit)
    {
        $unit->status = $unit->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $unit->save();

        return redirect()->route('unit.index')->with('success', 'Status unit diperbarui.');
    }
}