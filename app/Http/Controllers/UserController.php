<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UnitKerjaPemilik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('unit')->get();
        $units = UnitKerjaPemilik::all();
        return view('users.index', compact('users', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:3',
            'role'     => 'required|in:super_admin,unit_viewer',
            'unit_id'  => 'nullable|exists:unit_kerja_pemilik,unit_id',
            'status'   => 'required|in:Aktif,Nonaktif',
        ]);

        User::create([
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'unit_id'  => $request->unit_id,
            'status'   => $request->status,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'username' => 'required|unique:users,username,' . $user->id,
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'role'     => 'required|in:super_admin,unit_viewer',
            'unit_id'  => 'nullable|exists:unit_kerja_pemilik,unit_id',
            'status'   => 'required|in:Aktif,Nonaktif',
        ]);

        $data = $request->only(['username', 'email', 'role', 'unit_id', 'status']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }

    public function toggleStatus(User $user)
    {
        $user->status = $user->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $user->save();

        return redirect()->route('users.index')->with('success', 'Status user diperbarui.');
    }
}