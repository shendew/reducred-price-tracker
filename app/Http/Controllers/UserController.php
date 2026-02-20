<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    
    public function showLogin(){
        return view('auth.login');
    }

    public function login(Request $request){
        $validated=$request->validate([
            'email'=>'required|email|exists:users,email',
            'password'=>'required|string|min:6'
        ]);

        if(Auth::attempt($validated)){
            $request->session()->regenerate();
            return redirect()->route('url.dashboard');
        }

        throw ValidationException::withMessages([
            'email'=>['The provided credentials are incorrect.']
        ]);
    }
    public function showRegister(){
        return view('auth.register');
    }
    public function store(Request $request){
        $validated=$request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users',
            'password'=>'required|string|min:6|confirmed'
        ]);

        $user=User::create($validated);

        Auth::login($user);
        return redirect()->route('url.dashboard');
    }

    public function showProfile($id){
        $user=User::findOrFail($id);
        return view('auth.profile',['user'=>$user]);
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect()->route('auth.show');
    }
}
