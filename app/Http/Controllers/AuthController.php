<?php

namespace App\Http\Controllers;

use App\Models\SalesChannel;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'store_name' => 'required|string|max:120',
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = DB::transaction(function () use ($data) {
            $store = Store::create([
                'name' => $data['store_name'],
                'slug' => Str::slug($data['store_name']) . '-' . Str::random(4),
                'plan' => 'free',
            ]);

            foreach ([
                ['name' => 'Instagram', 'admin_percent' => 0, 'admin_fixed_fee' => 0],
                ['name' => 'TikTok Shop', 'admin_percent' => 6.50, 'admin_fixed_fee' => 1000],
                ['name' => 'Marketplace', 'admin_percent' => 8.00, 'admin_fixed_fee' => 1250],
                ['name' => 'Offline / Bazar', 'admin_percent' => 0, 'admin_fixed_fee' => 0],
            ] as $ch) {
                SalesChannel::create(['store_id' => $store->id] + $ch);
            }

            return User::create([
                'store_id' => $store->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'owner',
            ]);
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
