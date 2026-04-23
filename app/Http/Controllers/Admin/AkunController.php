<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user')->latest()->get();
        return view('admin.akun.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.akun.edit', compact('user'));
    }

    public function update(Request $request, User $user)
{
    $request->validate([
        'name'  => 'required|string|max:255',
        'jurusan' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
    ]);

    $data = [
        'name'  => $request->name,
        'email' => $request->email,
        'jurusan' => $request->jurusan,
    ];

    if ($request->filled('password')) {
        $request->validate([
            'password' => 'min:6'
        ]);
        $data['password'] = Hash::make($request->password);
    }

    $user->update($data);

    return redirect()->route('admin.users.index') // ✅ fix
        ->with('success', 'Data anggota berhasil diupdate');
}

public function destroy(User $user)
{
    if ($user->role === 'admin') {
        return back()->with('error', 'Admin tidak bisa dihapus');
    }

    $user->delete();

    return redirect()->route('admin.users.index') // ✅ fix
        ->with('success', 'Data anggota berhasil dihapus');
}
}