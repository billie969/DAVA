<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserAccountController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('q')) {
            $keyword = trim($request->string('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('nip_str', 'like', "%{$keyword}%")
                    ->orWhere('no_telepon', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('role') && in_array($request->role, [
            User::ROLE_ADMIN,
            User::ROLE_PETUGAS_FORENSIK,
            User::ROLE_PETUGAS_ADMINISTRASI,
            User::ROLE_KELUARGA_PELAPOR,
        ], true)) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(12)->withQueryString();

        $roleCounts = [
            'all' => User::count(),
            User::ROLE_ADMIN => User::where('role', User::ROLE_ADMIN)->count(),
            User::ROLE_PETUGAS_FORENSIK => User::where('role', User::ROLE_PETUGAS_FORENSIK)->count(),
            User::ROLE_PETUGAS_ADMINISTRASI => User::where('role', User::ROLE_PETUGAS_ADMINISTRASI)->count(),
            User::ROLE_KELUARGA_PELAPOR => User::where('role', User::ROLE_KELUARGA_PELAPOR)->count(),
        ];

        return view('admin.users.index', compact('users', 'roleCounts'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => [
                'required',
                Rule::in([
                    User::ROLE_ADMIN,
                    User::ROLE_PETUGAS_FORENSIK,
                    User::ROLE_PETUGAS_ADMINISTRASI,
                    User::ROLE_KELUARGA_PELAPOR,
                ]),
            ],
            'nip_str' => ['nullable', 'string', 'max:100'],
            'spesialisasi' => ['nullable', 'string', 'max:255'],
            'no_telepon' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
            'role.required' => 'Peran akun wajib dipilih.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'nip_str' => $validated['nip_str'] ?: null,
            'spesialisasi' => $validated['spesialisasi'] ?: null,
            'no_telepon' => $validated['no_telepon'] ?: null,
        ]);

        AuditLog::record(
            action: 'CREATE_USER',
            module: 'ADMIN',
            description: "Administrator membuat akun {$user->name} dengan peran [{$user->role_name}].",
            properties: [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role,
            ]
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Akun {$user->name} berhasil dibuat.");
    }
}
