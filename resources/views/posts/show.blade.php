@extends('layouts.base')

@section('titulo-page')
    {{$post->titulo}}
@endsection

@section('contenido')
    
    <div class=" container mx-auto md:flex">

        <div class=" md:w-1/2 flex flex-col items-center justify-center gap-3">
            <img src="{{asset('uploads' . '/' . $post->imagen)}}" alt="{{$post->titulo}}" class=" h-130">

            @if ($user->id == auth()->user()->id)

                <form method="POST" action="{{route('posts.destroy',$post)}}">
                    
                    @csrf
                    @method('DELETE')
                    <input 
                        type="submit" 
                        value="Eliminar Publicacion"
                        class="p-2 rounded bg-red-600 text-white font-bold cursor-pointer hover:bg-red-800 hover:transition-colors"
                    >
                </form>

                
            @endif

            

        </div>

        <div class=" md:w-1/2 flex flex-col bg-black rounded-2xl p-6 gap-5">
            
            <div class=" w-full flex flex-col gap-1  border-b-1 p-2 ">
                <div class=" flex flex-col gap-1">
                    <a href="{{route('posts.index',$user->username)}}"
                        class=" flex flex-row items-center gap-2"
                    >
                        <img src="{{$user->imagen ? asset('perfiles' . '/' . $user->imagen) 
                            : asset('img/usuario.svg')}}" 
                            alt="Imagen User"
                            height="30"
                            width="30"
                            class="rounded-full"
                        >
                        <span class=" text-xl font-bold text-white">{{$user->username}}</span>
                    </a>

                    <div class="flex flex-row items-center gap-2">

                        @auth
                            
                            @livewire('like-post', ['post' => $post])

                        @endauth

                        
                    </div>

                </div>
                

                <p>{!! $post->descripcion !!}</p>

                <p class=" text-sm text-gray-400">{{$post->created_at->diffForHumans()}}</p>
            </div>

            <div class=" w-full flex flex-col ">
                
                <h1 class=" text-2xl font-bold text-white mb-5">Sección Comentarios</h1>

                <div class=" w-full h-50 p-5 overflow-y-scroll no-scrollbar">

                    @if ($post->comentarios->count())
                        
                        <div class=" flex flex-col gap-5 ">
    
                            @foreach ($post->comentarios as $comentario)
                                
                                <div class=" flex flex-col gap-1">

                                    <p>

                                        <a href="{{route('posts.index',$comentario->user->username)}}"
                                            class=" flex flex-row items-center gap-2"
                                        >
                                            <img src="{{$comentario->user->imagen ? asset('perfiles' . '/' . $comentario->user->imagen) 
                                                : asset('img/usuario.svg')}}" 
                                                alt="Imagen User"
                                                height="30"
                                                width="30"
                                                class="rounded-full"
                                            >
                                            <span class=" text-md font-bold text-white">{{$comentario->user->username}}</span>
                                        </a>
                                        {{-- <a href="http://127.0.0.1:8000/dieg02s" class=" text-sm text-blue-600 hover:underline">@dieg02s</a> --}}
                                        {!! $comentario->comentario !!}
                                    </p>
                                    <p class=" text-sm text-gray-400">{{$comentario->created_at->diffForHumans()}}

                                </div>

                            @endforeach

                        </div>

                    @else
                        <p>No hay comentarios aun, crea uno!</p>
                    @endif

                </div>

                @auth
                    <div class=" mb-5 mt-5 border-t">

                        <form action="{{route('comentarios.store',['user'=>$user,'post'=>$post])}}" method="POST">
                            @csrf
                            <label for="comentario" class=" mb-2 block uppercase text-gray-200 font-bold mt-3">
                                Comentario
                            </label>

                            <div class=" w-full flex flex-row gap-5">
                                <textarea 
                                    name="comentario" 
                                    id="comentario"
                                    placeholder="Añade un comentario a esta publicación"
                                    class=" p-2 h-10 resize-none rounded-lg w-120 bg-zinc-800 " 

                                ></textarea>

                                <button class=" text-white text-xl font-bold cursor-pointer hover:underline">Publicar</button>
                            </div>

                        </form>

                    </div>    
                @endauth
                
            </div>

        </div>

    </div>

@endsection