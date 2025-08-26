<?php

namespace App\Http\Controllers\Post;

// require './vendor/autoload.php';
use Illuminate\Support\Str;
use Illuminate\Http\Request;


use App\Http\Controllers\Controller;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Imagick\Driver;

class ImagenController extends Controller
{
    //

    public function store(Request $request){


        $imagenEnviada = $request->file('file');

        $nombreImagen = Str::uuid() . "." . $imagenEnviada->extension(); 
        
        $manager = ImageManager::gd();
        $imagenServidor = $manager->read($imagenEnviada);

        $imagenServidor->resize(1000,1000);

        $rutaImagen = public_path('uploads') . '/' . $nombreImagen;

        $imagenServidor->save($rutaImagen);

        return response()->json(["imagen" => $nombreImagen]);
    }


    public function storeHistory(Request $request){

        $imagenEnviada = $request->file('file');

        $nombreImagen = Str::uuid() . "." . $imagenEnviada->extension(); 
        
        // dd($nombreImagen);
        // echo "Mensaje consola";
        $manager = ImageManager::gd();
        $imagenServidor = $manager->read($imagenEnviada);

        $imagenServidor->resize(1080,1350); 

        $rutaImagen = public_path('historias') . '/' . $nombreImagen;

        $imagenServidor->save($rutaImagen);

        return response()->json(["imagen" => $nombreImagen]);

    }

}
