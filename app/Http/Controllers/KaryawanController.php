<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::with('user')
            ->orderBy('nama')
            ->get();

        return view('karyawan.index', compact('karyawan'));
    }

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'          => 'required|string|max:255',
            'alamat'        => 'required|string',
            'no_hp'         => 'required|string|max:25',
            'tanggal_masuk' => 'required|date',
            'email'         => 'required|email|max:255|unique:users,email',
            'password'      => 'required|string|min:6',
        ], [
            'email.unique' => 'Email tersebut sudah dipakai akun lain.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        DB::transaction(function () use ($data) {
            $karyawan = Karyawan::create([
                'nama'          => $data['nama'],
                'alamat'        => $data['alamat'],
                'no_hp'         => $data['no_hp'],
                'tanggal_masuk' => $data['tanggal_masuk'],
            ]);

            User::create([
                'name'        => $karyawan->nama,
                'email'       => $data['email'],
                'password'    => Hash::make($data['password']),
                'role'        => 'karyawan',
                'karyawan_id' => $karyawan->id,
            ]);
        });

        return redirect()
            ->route('karyawan.index')
            ->with('success', 'Data karyawan dan akun login berhasil dibuat.');
    }

    public function edit(Karyawan $karyawan)
    {
        $karyawan->load('user');

        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $user = $karyawan->user;

        $data = $request->validate([
            'nama'          => 'required|string|max:255',
            'alamat'        => 'required|string',
            'no_hp'         => 'required|string|max:25',
            'tanggal_masuk' => 'required|date',
            'email'         => [
                $user ? 'required' : 'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'password'      => [
                'nullable',
                $user ? 'string' : 'required_with:email',
                'string',
                'min:6',
            ],
        ], [
            'email.unique'           => 'Email tersebut sudah dipakai akun lain.',
            'password.required_with' => 'Password wajib diisi untuk membuat akun login baru.',
            'password.min'           => 'Password minimal 6 karakter.',
        ]);

        DB::transaction(function () use ($data, $karyawan, $user) {
            $karyawan->update([
                'nama'          => $data['nama'],
                'alamat'        => $data['alamat'],
                'no_hp'         => $data['no_hp'],
                'tanggal_masuk' => $data['tanggal_masuk'],
            ]);

            if ($user) {
                $payloadUser = [
                    'name'  => $karyawan->nama,
                    'email' => $data['email'],
                ];

                if (! empty($data['password'])) {
                    $payloadUser['password'] = Hash::make($data['password']);
                }

                $user->update($payloadUser);
            } elseif (! empty($data['email'])) {
                User::create([
                    'name'        => $karyawan->nama,
                    'email'       => $data['email'],
                    'password'    => Hash::make($data['password']),
                    'role'        => 'karyawan',
                    'karyawan_id' => $karyawan->id,
                ]);
            }
        });

        return redirect()
            ->route('karyawan.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Karyawan $karyawan)
    {
        DB::transaction(function () use ($karyawan) {
            $karyawan->user?->delete();
            $karyawan->delete();
        });

        return redirect()
            ->route('karyawan.index')
            ->with('success', 'Data karyawan beserta akun login berhasil dihapus.');
    }
}