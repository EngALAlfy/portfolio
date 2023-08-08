<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //

    function showLogin(){
        return view('login');
    }

    function login(LoginRequest $request){
        $credentials = $request->validated();

        if (Auth::attempt($credentials , $request->input('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        Session()->flash('error' , 'خطأ في تسجيل الدخول');

        return back()->withInput()->withErrors([
            'email' => 'اسم المستخدم او كلمة السر خاطئة',
        ]);
    }

    function logout(){
        Auth::logout();
        return redirect()->route('login');
    }
}
