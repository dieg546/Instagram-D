<?php

namespace App\Http\Controllers;

use App\Models\Historia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class HistoriaController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){

        return view('posts.create-history');

    }

    public function store(Request $request){

        $request->validate([

            'imagen'=>'required',

        ]);

        $user = Historia::where('user_id',Auth::user()->id)->get();

        if($user->count()>0){
            
            Historia::where('user_id',Auth::user()->id)->update([

                'imagen' => $request->imagen
            
            ]);    

        }else{
            
            Historia::create([

                'user_id' => Auth::user()->id,
                'imagen' => $request->imagen
            
            ]);

        }

        return redirect()->route('home');

    }


}
