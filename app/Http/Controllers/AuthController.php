<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Register;
use App\Models\Product;
use App\Models\User;


class AuthController extends Controller
{
  public function showLogin()
{
    if (Auth::check()) {

        if (Auth::user()->is_admin) {
            return redirect('/dashboard');
        }

        return redirect('/');

    }

    return view('login');
}
  public function showRegister() {
         return view('register');
      }
public function showDashboard()
{
    return view('dashboard', [
        'totalProducts' => Product::count(),
        'totalUsers'    => User::count(),
    ]);
}

public function login(Request $request)
{
    $data = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($data)) {

        $request->session()->regenerate();

        // Check Admin or Normal User

        if (Auth::user()->is_admin) {

            return redirect('/dashboard');

        } else {

            return redirect('/');

        }

    }

    return back()->withErrors([
        'email' => 'Wrong information'
    ]);
}
public function logout(Request $request)
 {  Auth::logout();
     $request->session()->invalidate();
         $request->session()->regenerateToken();

        return redirect('/login');
    }
}