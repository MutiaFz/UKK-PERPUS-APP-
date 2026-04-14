<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderByRaw("FIELD(role, 'admin', 'siswa')")->get();

        $data = array(
            'title'         => 'Data Admin',
            'menuAdminUser' => 'active',
            'users'         => $users, 
        );
        
        return view('admin.user.index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah User',
            'menuAdminUser' => 'active'
        ];
        return view('admin.user.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email', 
            'password'   => 'required|min:8',         
            'role'       => 'required|in:admin,siswa,petugas',
            'kelas'      => 'nullable|string',
            'no_telepon' => 'nullable|numeric',
            'alamat'     => 'nullable|string',
        ], [
            'email.unique'       => 'Email ini sudah terdaftar, silakan gunakan email lain.',
            'email.email'        => 'Format email tidak valid.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        DB::transaction(function () use ($request) {
            // Create User
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => $request->role,
            ]);

            // Create Anggota (Otomatis terhubung via id_user)
            Anggota::create([
                'id_user'    => $user->id, 
                'nama'       => $request->name,
                'kelas'      => $request->kelas,
                'no_telepon' => $request->no_telepon,
                'alamat'     => $request->alamat,
            ]);
        });

        return redirect()->route('user.index')->with('success', 'Data Anggota & User berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $user = User::with('anggota')->findOrFail($id);
        return view('admin.user.show', compact('user')); 
    }

    public function edit(string $id)
    {
        $user = User::with('anggota')->findOrFail($id);
        
        $data = [
            'title' => 'Edit User',
            'menuAdminUser' => 'active',
            'user' => $user
        ];

        return view('admin.user.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email', 
            'password'   => 'required|min:8',          
            'role'       => 'required|in:admin,siswa,petugas',
            'kelas'      => 'nullable|string',
            'no_telepon' => 'nullable|numeric',
            'alamat'     => 'nullable|string',
        ], [
            'email.unique'       => 'Email ini sudah terdaftar, silakan gunakan email lain.',
            'email.email'        => 'Format email tidak valid.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        DB::transaction(function () use ($request, $user) {
            $userData = [
                'name'  => $request->name,
                'email' => $request->email,
                'role'  => $request->role,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);

            $user->anggota()->updateOrCreate(
                ['id_user' => $user->id],
                [
                    'nama'       => $request->name,
                    'kelas'      => $request->kelas,
                    'no_telepon' => $request->no_telepon,
                    'alamat'     => $request->alamat,
                ]
            );
        });

        return redirect()->route('user.index')->with('success', 'Data User berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', 'User berhasil dihapus!');
    }
}