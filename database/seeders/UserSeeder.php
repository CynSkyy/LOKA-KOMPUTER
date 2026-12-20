<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@loka.test'],
            [
                'name'        => 'Admin',
                'password'    => Hash::make('password123'),
                'role'        => 'admin',
                'karyawan_id' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'owner@loka.test'],
            [
                'name'        => 'Owner',
                'password'    => Hash::make('password123'),
                'role'        => 'owner',
                'karyawan_id' => null,
            ]
        );

        $karyawanPertama = Karyawan::orderBy('id')->first();

        User::updateOrCreate(
            ['email' => 'karyawan@loka.test'],
            [
                'name'        => $karyawanPertama ? $karyawanPertama->nama : 'Karyawan',
                'password'    => Hash::make('password123'),
                'role'        => 'karyawan',
                'karyawan_id' => $karyawanPertama?->id,
            ]
        );
    }
}