<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Notificacion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth')->except(['show','index']);
    }

    public function index(User $user){

        $posts = Post::where('user_id',$user->id)->latest()->get();

        return view('inicio',[
            'user'=>$user,
            'posts'=> $posts
        ]);

    }

    public function create(){

        return view('posts.create');

    }

    public function store(Request $request){

        $request->validate([

            'titulo' => 'max:200|required',
            'descripcion' => 'required|max:200',
            'imagen' => 'required'

        ]);

        $nuevoTexto = $request->descripcion;
        preg_match_all('/@([\w\d_]+)/', $request->descripcion, $matches);
        
        // dd($matches);

        if($matches[1]!=[]){
            
            $userFind = User::where('username',$matches[1][0])->first();
            
            if($userFind){

                $urlHtml = route('posts.index',$userFind);

                $nuevoTexto = str_replace($matches[0][0],
                    '<a href="' .$urlHtml. '" class=" text-sm text-blue-400 hover:underline">'. $matches[0][0] .'</a>',
                    $request->descripcion
                );

                Notificacion::create([ 

                    'user_id' => $userFind->id,
                    'action_user' => Auth::user()->id,
                    'mensaje' => "Te ha etiquetado en su publicación: {$request->titulo}"

                ]); 

                app(EmailController::class)->sendEmail($userFind->email,"Te han etiquetado en una publicacion",
                    'El usuario '. Auth::user()->username .' te ha etiquetado en su publicación: ' . $request->titulo);

            }

        }

        Post::create([

            'titulo' => $request->titulo,
            'descripcion' => $nuevoTexto,
            'imagen' => $request->imagen,
            'user_id' => Auth::user()->id

        ]);

        return redirect()->route('posts.index',Auth::user()->username);
    }

    public function show(User $user,Post $post){

        return view('posts.show',[
            "post" => $post,
            "user" => $user
        ]);

    }

   public function destroy(Post $post){

        Gate::allows('destroy',$post);
        $post->delete();

        
        $image_path = public_path('uploads/' . $post->imagen);

        if(File::exists($image_path))
        {

            unlink($image_path);

        }

        return redirect()->route('posts.index',Auth::user()->username);

   }

}
