@extends('layouts.base')

@section('titulo-page')
    
    Visualizando notificaciones: {{auth()->user()->username}}

@endsection

@section('contenido')
    
    <div class=" w-full flex flex-col items-center">

        <div class=" w-1/2 rounded-2xl bg-zinc-800 h-auto overflow-y-auto p-5 flex flex-col gap-5">

            @foreach ($notificaciones as $notificacion)
                
                <div class=" w-full p-5 rounded-2xl bg-zinc-600 flex flex-col gap-2">

                    <a href="{{route('posts.index',$notificacion->autor->username)}}"
                        class=" flex flex-row items-center gap-2"
                    >
                        <img src="{{$notificacion->autor->imagen ? asset('perfiles' . '/' . $notificacion->autor->imagen) 
                            : asset('img/usuario.svg')}}" 
                            alt="Imagen User"
                            height="30"
                            width="30"
                            class="rounded-full"
                        >
                        <span class=" text-xl font-bold text-white">{{$notificacion->autor->username}}</span>
                    </a>

                    <p class=" font-bold text-md">{{$notificacion->mensaje}}</p>
                    <p class=" text-gray-400">{{$notificacion->created_at->diffForHumans()}}</p>
                    
                    <form action="{{route('notificacion.destroy',$notificacion)}}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button 
                            type="submit"
                            class=" bg-red-500 text-white text-sm font-bold p-2 rounded-sm cursor-pointer"
                        >Eliminar Notificación</button>

                    </form>

                </div>

            @endforeach

        </div>

    </div>

@endsection