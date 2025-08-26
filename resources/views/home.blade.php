@extends('layouts.base')

@section('titulo-page')
    Bienvenido!
@endsection
 
@section('contenido')
    
    {{-- fixed inset-0 flex items-center justify-center bg-black bg-opacity-70 --}}

    <div class="card-story hidden" id="card-id">
        <div class="w-1/4 h-150 bg-amber-400 rounded-2xl shadow-lg " id="show-card">
            
            <div class="flex flex-col h-150 justify-between p-3">

                <div class=" flex flex-row gap-2 items-center">

                    <img src="" 
                        alt="Imagen User"
                        height="40"
                        width="40"
                        id="user-history-img"
                        class=" rounded-full"
                    >
                    <p id="nombre-usuario-history" class=" font-bold text-white"></p>   

                </div>
                         

                <form  method="POST" class="flex flex-row gap-3 items-center justify-center" id="form-chath">
                    @csrf
                    <input type="text" class=" p-2 mb-2 h-[40px] w-full rounded-2xl text-white border-2" placeholder="Enviar Mensaje" name="mensaje">
                    <button type="submit" class=" text-black bg-white font-bold p-3 rounded-2xl cursor-pointer">Enviar</button>
                </form>
    
            </div>

        </div>
    </div>

    @if ($posts->count())
        
        <div class=" w-full flex items-center justify-center mb-5">

            <div class=" w-1/2 bg-zinc-800 h-30 rounded-lg p-5 flex flex-row items-center gap-10 overflow-x-auto overflow-y-hidden">
                
                <div class=" flex flex-col gap-2 justify-center items-center">

                    <a href="{{route('historia.index')}}"
                        class=" flex flex-row items-center gap-2"
                    >
                        <img src="{{auth()->user()->imagen ? asset('perfiles' . '/' . auth()->user()->imagen) 
                            : asset('img/usuario.svg')}}" 
                            alt="Imagen User"
                            height="60"
                            width="60"
                            class="rounded-full"
                        >
                    </a>
                    <span class=" text-sm font-bold text-white">Tu Historia</span>
                </div>
                <div class=" flex flex-row gap-10">
                    
                    @foreach ($following as $follow)
                        
                        <div class=" stories flex flex-col gap-2 justify-center items-center cursor-pointer" id="story-user" data-story='@json($follow)'>

                            <div 
                                class=" flex flex-row items-center gap-2"
                            >
                                <img src="{{$follow->user->imagen ? asset('perfiles' . '/' . $follow->user->imagen) 
                                    : asset('img/usuario.svg')}}" 
                                    alt="Imagen User"
                                    height="60"
                                    width="60"
                                    id="img-user-history{{$follow->user_id}}"
                                    class=" user-img rounded-full p-1 border-3 border-amber-600"
                                >
                            </div>
                            <span class=" text-sm font-bold text-white" id="username-history{{$follow->user_id}}">{{$follow->user->username}}</span>
                        </div>

                    @endforeach

                </div>

            </div>

        </div>

        <div class=" w-full flex flex-row items-start justify-center gap-5">

            <div class=" w-1/2 p-5 bg-zinc-800 rounded-lg">
                @foreach ($posts as $post)

                    <div class=" flex flex-col border-b-2 mb-5 p-3 gap-3">
                        <a href="{{route('posts.index',$post->user)}}"
                            class=" flex flex-row items-center gap-2"
                        >
                            <img src="{{$post->user->imagen ? asset('perfiles' . '/' . $post->user->imagen) 
                                : asset('img/usuario.svg')}}" 
                                alt="Imagen User"
                                height="40"
                                width="40"
                                class="rounded-full"
                            >
                            <span class=" text-xl font-bold text-white">{{$post->user->username}}</span>
                        </a>

                        <a href="{{route('posts.show',['user'=>$post->user,'post'=>$post])}}">
                            <img src="{{asset('uploads' . '/' . $post->imagen)}}" alt="{{$post->titulo}}" height="600" width="600">
                        </a>
                        
                        <h1 class=" text-xl font-bold text-white">{{$post->titulo}}</h1>
                        <p class=" text-sm text-gray-400">{{$post->created_at->diffForHumans()}}</p>
                    </div>


                @endforeach
 
            </div>

            <div class=" w-1/5 h-100 bg-zinc-800 p-5 rounded-lg flex flex-col gap-2">

                <h1 class=" font-bold text-white">Tal vez te interese seguir:</h1>

                <div class=" w-full p-3 h-100 overflow-y-scroll no-scrollbar flex flex-col gap-1">

                    @foreach ($users as $user)
                        
                        @if ($user->username !== auth()->user()->username)
                            
                            <div class="p-3 flex flex-col gap-2">

                                <a href="{{route('posts.index',$user->username)}}"
                                    class=" flex flex-row items-center gap-2"
                                >
                                    <img src="{{$user->imagen ? asset('perfiles' . '/' . $user->imagen) 
                                        : asset('img/usuario.svg')}}" 
                                        alt="Imagen User"
                                        height="40"
                                        width="40"
                                        class="rounded-full"
                                    >
                                    <span class=" text-xl font-bold text-white">{{$user->username}}</span>
                                </a>

                                <p class=" text-sm text-blue-400">Total seguidores: <span class=" font-bold text-white">{{$user->followers->count()}}</span></p>

                            </div>

                        @endif

                    @endforeach

                </div>

            </div>

        </div>        

    @else
        

        <div class=" w-full p-5 flex flex-col justify-center items-center">
            
            <div class="w-1/2 bg-zinc-700 flex flex-col items-center justify-center p-5">
                
                <h1 class=" text-xl font-bold">
                    Aún no sigues a nadie, prueba <a href="{{route('busqueda')}}" class=" text-blue-400 hover:underline">buscando</a> un usuario.
                </h1>

                <div class=" p-3  rounded-full">
                    
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-30">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 15.75-2.489-2.489m0 0a3.375 3.375 0 1 0-4.773-4.773 3.375 3.375 0 0 0 4.774 4.774ZM21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>                     
                </div>

            </div>

        </div>

    @endif

@endsection

@push('scripts')

    @vite('resources/js/historias.js')

@endpush