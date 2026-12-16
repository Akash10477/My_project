<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Register;


class AuthController extends Controller
{  
 public function showLogin() {
      return view('login');
    }
public function showRegister(){
      return view ('register');
    }

 public function login (Request $request){

 $email = $request->input('email');
    $password = $request->input('password');

    $data= Register::where('email', $email)->first();

  if($data){
    if (Hash::check($password, $data->password)){
     return redirect('/dashboard');
    }
      else{
            return "Wrong Password!";
        }
  } 
else {
  return "No user found." ;
}
 }   

public function showDashboard(){
   return view('dashboard');
}

}
