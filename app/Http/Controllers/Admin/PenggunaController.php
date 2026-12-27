<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PenggunaRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', '');

        $penggunas = User::when($q !== '', function ($query) use ($q) {
            $query->where(function ($query) use ($q) {
                $query->whereLike('name', "%{$q}%", caseSensitive: false)
                    ->orWhereLike('email', "%{$q}%", caseSensitive: false);
            });
        })
            ->when(in_array($role, User::ROLES, true), function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', [
            'penggunas' => $penggunas,
            'q' => $q !== '' ? $q : null,
            'role' => $role !== '' ? $role : null,
        ]);
    }

    public function create(): View
    {
        return view('admin.pengguna.create', [
            'pengguna' => new User(['role' => 'editor']),
        ]);
    }

    public function store(PenggunaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $pengguna = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => $data['password'],
        ]);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', "Pengguna \"{$pengguna->name}\" berhasil ditambahkan.");
    }

    public function edit(User $pengguna): View
    {
        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(PenggunaRequest $request, User $pengguna): RedirectResponse
    {
        $data = $request->validated();

        if ($pengguna->is($request->user()) && $data['role'] !== 'admin') {
            throw ValidationException::withMessages([
                'role' => 'Anda tidak dapat menurunkan role akun sendiri.',
            ]);
        }

        $pengguna->name = $data['name'];
        $pengguna->email = $data['email'];
        $pengguna->role = $data['role'];

        if (filled($data['password'] ?? null)) {
            $pengguna->password = $data['password'];
        }

        $pengguna->save();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', "Pengguna \"{$pengguna->name}\" berhasil diperbarui.");
    }

    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->is($request->user())) {
            throw ValidationException::withMessages([
                'pengguna' => 'Anda tidak dapat menghapus akun sendiri.',
            ]);
        }

        $nama = $pengguna->name;
        $pengguna->delete();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', "Pengguna \"{$nama}\" berhasil dihapus.");
    }
}
