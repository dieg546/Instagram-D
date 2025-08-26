@extends('layouts.base')

@section('titulo-page')
    
    Instagram Chat

@endsection

@section('contenido')
    
    <div class=" w-full h-auto flex items-center justify-center">

        <div class=" w-1/2 p-5 flex flex-col gap-5">

           @foreach ($users as $user)

                <div class=" flex flex-row border rounded-2xl p-5 justify-between">

                    <div class="flex flex-col">
                        
                        <a href="{{route('chat.usuario',$user->username)}}"
                            class=" flex flex-row items-center gap-2"
                        >
                            <img src="{{$user->imagen ? asset('perfiles' . '/' . $user->imagen) 
                                : asset('img/usuario.svg')}}" 
                                alt="Imagen User"
                                height="50"
                                width="50"
                                class="rounded-full"
                            >
                            <span class=" text-2xl font-bold text-white">{{$user->username}}</span>
                        </a>
                    </div>

                    {{-- <p>{{$user->unread_message_count}}</p> --}}

                </div>

                
            @endforeach  

        </div>

    </div>

@endsection