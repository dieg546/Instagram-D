<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\EmailController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PharIo\Manifest\Author;

class RegisterController extends Controller
{
    // 

    public function index(){

        return view("auth.registro");

    }

    public function store(Request $request){

        // dd($request);

        $request->validate([

            "name" => "required|min:5",
            "username" => "required|min:5|max:20|unique:users",
            "email" => "required|unique:users|email|max:60",
            "password" => "required|confirmed"
            
        ]);

        // dd("creando usuario");
        User::create([
            'name' => $request->name,
            'username' => Str::slug($request->username),
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        Auth::attempt($request->only('email','password'));

        app(EmailController::class)->sendEmail($request->email,"Registro en Instagram","Bienvenido a Instagram, gracias por registrarte");

        return redirect()->route('posts.index',Auth::user()->username);

    }   

}
