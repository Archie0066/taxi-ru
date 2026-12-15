<?php

namespace App\Http\Controllers;

use App\Models\Passenger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('passenger')->attempt($data)) {
            $user = Auth::guard('passenger')->user();

            if ($user->email === 'admin@taxipark.ru') {
                return redirect()->route('admin.orders');
            }

            return redirect()->route('profile');
        }

        return back()->withErrors(['phone' => 'Неверный телефон или пароль']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'phone' => 'required|unique:passengers',
            'email' => 'required|email|unique:passengers',
            'password' => 'required|min:6|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);
        $passenger = Passenger::create($data);

        Auth::guard('passenger')->login($passenger);

        if ($passenger->email === 'admin@taxipark.ru') {
            return redirect()->route('admin.orders');
        }

        return redirect()->route('profile');
    }

    public function logout()
    {
        Auth::guard('passenger')->logout();
        return redirect()->route('home');
    }
}
