<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    //

    public function index(){

        return view('auth.login');

    }

    public function store(Request $request){

    
        $request->validate([

            'username' =>'required',
            "password" => 'required',

        ]);

        if(!(Auth::attempt($request->only('username','password')))){

            return back()->with('mensaje','Credenciales Incorrectas');

        }

        return redirect()->route('posts.index',Auth::user()->username);

    }

}
