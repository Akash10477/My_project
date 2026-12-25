<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'phone'    => 'required|digits:11',
            'password' => 'required|min:6',
        ]);

    $user = User::create($data);
 Auth::login($user);
 $request->session()->regenerate();

        return redirect('/');
    }
}