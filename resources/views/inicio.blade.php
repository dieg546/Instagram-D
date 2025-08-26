@extends('layouts.base')

@section('titulo-page')
    
    @if (auth()->user()->username===$user->username)
        Tu Cuenta
    @else 
        
        Perfil de {{$user->username}}

    @endif

@endsection

@section('contenido')
    
 
    <div class=" flex justify-center">

        <div class=" w-full md-w-8/12 lg:w-6/12 md:flex">

            <div class=" md:w-8/12 lg:w-6/12 px-5">

                @if ($user->imagen)

                    <img src="{{asset('perfiles' . '/' . $user->imagen)}}" alt="default usuario" class=" rounded-full">

                @else
                    <img src="{{asset('img/usuario.svg')}}" alt="default usuario">    
                @endif

                
            </div>

            <div class=" md:w-8/12 lg:w-6/12 px-5 md:flex flex-col md:justify-center">
                
                <div class="flex items-center gap-2">
                        
                    <p class=" text-gray-200 text-2xl">{{$user->username}}</p>

                    @auth
                        
                        @if ($user->id === auth()->user()->id)
                            
                            <a href="{{route('perfil.index',$user)}}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                </svg>
                            </a>

                        @endif

                    @endauth

                </div>

                <div class=" flex flex-col gap-3 mt-4">
                    <p class=" text-md text-gray-300">@choice('Seguidor|Seguidores',$user->followers->count()): <span class=" font-bold text-gray-300">{{$user->followers->count()}}</span></p>
                    <p class=" text-md text-gray-300">Siguiendo: <span class=" font-bold text-gray-300">{{$user->followings->count()}}</span></p>
                    <p class=" text-md text-gray-300">Posts: <span class=" font-bold text-gray-300">{{$posts->count()}}</span></p>

                    @auth

                        @if ($user->id !== auth()->user()->id)

                            @if (!($user->siguiendo(auth()->user())))
                                    
                                <form action="{{route('users.follow',$user)}}" method="POST">
                                    @csrf

                                    <input 
                                        type="submit"
                                        class=" bg-blue-600 text-white uppercase rounded-lg p-2 w-30 font-bold cursor-pointer hover:bg-blue-700 hover:transition"
                                        value="Seguir"
                                    >

                                </form>

                            @else
                            
                                <form action="{{route('users.unfollow',$user)}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <input 
                                        type="submit"
                                        class=" bg-red-600 text-sm text-white uppercase rounded-lg p-2 font-bold cursor-pointer hover:bg-red-700 hover:transition"
                                        value="Dejar de Seguir"
                                    >

                                </form>

                            @endif

                        @endif

                    @endauth
                    

                </div>
                
            </div>

        </div>

    </div>

    <section>

        <h2 class=" text-4xl font-bold text-gray-100 text-center my-10">Publicaciones</h2>

        @if ($posts->count())
                
            <div class=" grid md:grid-cols-2 lg:grid-cols-3 gap-3">

                    
                @foreach ($posts as $post)
                    
                    <div>

                        <a href="{{route('posts.show',['post'=>$post,'user'=>$user])}}">
                            <img src="{{asset('uploads'). "/" .$post->imagen}}" alt="Imagen {{$post->titulo}}">
                        </a>

                    </div>

                @endforeach

            </div>          

        @else
            


            <div class=" w-full flex flex-col justify-center items-center gap-5">

                @if (auth()->user()->id===$user->id)
                    
                    <h1 class=" text-xl font-bold text-white">Aún no hay publicaciones, <a href="{{route('posts.create')}}" class=" text-blue-400 hover:underline">crea una</a>.</h1>
                
                @else
                    
                    <h1 class=" text-xl font-bold text-white">Este usuario aún no tiene publicaciones.</h1>

                @endif

                
                <div class=" p-5 bg-zinc-700 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-30">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                    </svg>
                </div>


            </div>
            

        @endif



    </section>

@endsection