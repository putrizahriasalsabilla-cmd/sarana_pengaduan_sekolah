<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('siswa')->orderBy('id', 'desc');

        if ($request->search) {
            $query->where('username', 'like', '%' . $request->search . '%')
                  ->orWhere('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('role', 'like', '%' . $request->search . '%')
                  ->orWhere('nisn', 'like', '%' . $request->search . '%');
        }

        $user = $query->paginate(10)->withQueryString();
        $siswa = Siswa::all();

        return view('admin.user', compact('user', 'siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:user,username',
            'password' => 'required|min:6',
            'nama'     => 'required',
            'role'     => 'required',
            'nisn'     => 'nullable|required_if:role,Siswa',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'nama'     => $request->nama,
            'role'     => $request->role,
            'nisn'     => $request->role === 'Siswa' ? $request->nisn : null,
        ]);

        return redirect()->route('admin.user')
            ->with('success', 'User berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|unique:user,username,' . $id,
            'nama'     => 'required',
            'role'     => 'required',
            'password' => 'nullable|min:6',
            'nisn'     => 'nullable|required_if:role,Siswa',
        ]);

        $user = User::findOrFail($id);

        $data = [
            'username' => $request->username,
            'nama'     => $request->nama,
            'role'     => $request->role,
            'nisn'     => $request->role === 'Siswa' ? $request->nisn : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.user')
            ->with('success', 'User berhasil diperbarui');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('admin.user')
            ->with('success', 'User berhasil dihapus');
    }
}
