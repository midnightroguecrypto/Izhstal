<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.schedule.index');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $adminPassword = env('ADMIN_PASSWORD', 'admin123');

        if ($request->input('password') === $adminPassword) {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.schedule.index');
        }

        return back()->withErrors(['password' => 'Неверный пароль']);
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect()->route('admin.login');
    }
}