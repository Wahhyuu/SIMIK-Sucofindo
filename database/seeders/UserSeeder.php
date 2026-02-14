<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun Super Admin
        User::create([
            'username' => 'admin',
            'email'    => 'admin@bjm.com',
            'password' => Hash::make('123'), // password: 123
            'role'     => 'super_admin',
            'unit_id'  => 'BJM',
            'status'   => 'Aktif',
        ]);
    }
}