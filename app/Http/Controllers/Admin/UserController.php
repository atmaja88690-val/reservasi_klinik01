<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function editRole($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit-role', compact('user'));
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:Pasien,Admin,Dokter',
        ]);

        if ($id == session('admin_user.id')) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        User::findOrFail($id)->update(['role' => $request->role]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Role user berhasil diperbarui.');
    }
}
