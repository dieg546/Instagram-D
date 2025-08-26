<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Notificacion;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller
{
    //

    public function store(User $user,Post $post, Request $request){

        $request->validate([

            'comentario' => 'max:200|required'

        ]);

        $nuevoTexto = $request->comentario;
        preg_match_all('/@([\w\d_]+)/', $request->comentario, $matches);

        if($matches[1]!=[]){
            
            $userFind = User::where('username',$matches[1][0])->first();
            
            if($userFind){

                $urlHtml = route('posts.index',$userFind);

                $nuevoTexto = str_replace($matches[0][0],
                    '<a href="' .$urlHtml. '" class=" text-sm text-blue-400 hover:underline">'. $matches[0][0] .'</a>',
                    $request->comentario
                );

                Notificacion::create([ 

                    'user_id' => $userFind->id,
                    'action_user' => Auth::user()->id,
                    'mensaje' => "Te ha etiquetado en un comentario en la publicación: {$post->titulo} de @". $post->user->username

                ]); 
            }

            app(EmailController::class)->sendEmail($userFind->email,"Te han etiquetado en un comentario",
                    'El usuario '. Auth::user()->username .' te ha etiquetado en la publicación: '. $post->titulo . ' de : @'. $post->user->username );

        }else{
            
            app(EmailController::class)->sendEmail($post->user->email,"Han realizado un comentario",
                    'El usuario '. Auth::user()->username .' Ha hecho un comentario en tu publicación: '. $post->titulo);

        }
        
        Comentario::create([

            'user_id' => Auth::user()->id,
            'post_id' => $post->id,
            'comentario' => $nuevoTexto

        ]);

        Notificacion::create([ 

            'user_id' => $user->id,
            'action_user' => Auth::user()->id,
            'mensaje' => "Ha comentado tu publicacion: {$post->titulo}"

        ]);

        // $mainUser = Auth::user()->username;

        return back();

    }

}
