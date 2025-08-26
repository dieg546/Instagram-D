<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;

class PerfilController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');

    }

    public function index(){

        return view('perfil.index');

    }

    public function store(Request $request){
        
        $request->validate([

            "username" => ['required','unique:users,username,'. Auth::user()->id,'min:3','max:20'],
        ]);

        if($request->imagen){

            $imagenEnviada = $request->file('imagen');

            $nombreImagen = Str::uuid() . "." . $imagenEnviada->extension(); 
            
            $manager = ImageManager::gd();
            $imagenServidor = $manager->read($imagenEnviada);

            $imagenServidor->resize(750,750);

            $rutaImagen = public_path('perfiles') . '/' . $nombreImagen;

            $imagenServidor->save($rutaImagen);

        }

        $usuario = User::find(Auth::user()->id);

        $usuario->username = $request->username;
        $usuario->imagen = $nombreImagen ?? Auth::user()->imagen ??'';
        $usuario->save();
        

        return redirect()->route('posts.index',$usuario->username);

    }

}
