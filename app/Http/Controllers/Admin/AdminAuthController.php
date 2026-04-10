<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_user')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)
                    ->where('role', 'Admin')
                    ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Email atau password salah, atau akun bukan admin.',
            ]);
        }

        session(['admin_user' => [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
        ]]);

        return redirect()->route('admin.dashboard');
    }

    public function logout()
    {
        session()->forget('admin_user');
        return redirect()->route('admin.login');
    }
}
