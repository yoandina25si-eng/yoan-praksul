<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $username = 'admin';
        $password = 'admin';

        if (
            $request->username === $username &&
            $request->password === $password
        ) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('guest.login')
            ->with('error', 'Username atau password salah!');
    }
}