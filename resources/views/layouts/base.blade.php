<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @stack('styles')
        @vite('resources/css/app.css')
        @vite('resources/js/app.js')
        <title>InstagramD - @yield('titulo-page')</title>
        
    </head>
    <body class=" bg-zinc-900 text-white">

        <header class=" p-5 border-b">

            <div class=" container mx-auto flex justify-between items-center">

                <a href="{{route('home')}}" class=" text-4xl font-bold cursor-pointer">Instagram</a>

                @if (auth()->user())
{{--                     
                    <livewire:counter /> --}}

                    <nav class=" flex gap-5 items-center ">

                        <a href="{{route('chat.busqueda',auth()->user()->username)}}" class=" flex flex-row" title="Chat">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.526 1.526 0 0 1 1.037-.443 48.282 48.282 0 0 0 5.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                            </svg>

                        </a>

                        <a href="{{route('notificacion.index')}}" class="relative inline-flex items-center" title="Notificaciones">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>

                            @if (auth()->user()->notificaciones->count()>0)
                                <div class=" absolute inline-flex items-center justify-center -top-0 -end-0 rounded-full text-white bg-red-500 w-2 h-2 text-sm">
                                    {{-- {{auth()->user()->notificaciones->count()}} --}}
                                </div>    
                            @endif

                        </a>
                        
                        <a href="{{route('busqueda')}}" class=" flex flex-row" title="Buscar usuario">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            
                        </a>

                        <a href="{{route("posts.create")}}" class=" flex items-center gap-2 text-gray-200 cursor-pointer" title="Crear Post">

                            <img src="{{asset('img/Crear.svg')}}" alt="imagen crear" width="30" height="30">

                            
                        </a>
                        

                        {{-- <a href="{{route('posts.index',auth()->user()->username)}}">
                            Hola:
                            <span>{{auth()->user()->username}}</span>
                        </a> --}}

                        <form action="{{route('logout')}}" method="POST" title="Cerrar Sesión">
                            @csrf
                            <button type="submit" class="mt-1 cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                </svg>

                            </button>

                        </form>

                        <a href="{{route('posts.index',auth()->user()->username)}}"
                            class=" flex flex-row items-center gap-2"
                            
                        >
                            <img src="{{auth()->user()->imagen ? asset('perfiles' . '/' . auth()->user()->imagen) 
                                : asset('img/usuario.svg')}}" 
                                alt="Imagen User"
                                height="30"
                                width="30"
                                class="rounded-full"
                            >
                            <span class=" text-xl font-bold text-white">{{auth()->user()->username}}</span>
                        </a>

                    </nav>
                
                    {{-- <a class=" font-bold uppercase text-gray-300" href="{{route('logout')}}">Cerrar Sesión</a> --}}

                @else
                    
                    <nav class=" flex gap-5">

                        <a class=" font-bold uppercase text-gray-300" href="{{route('login')}}">Iniciar Sesión</a>
                        <a class=" font-bold uppercase text-gray-300" href="{{route('register')}}">Registro</a>

                    </nav>

                @endif

            </div>

        </header>

        <main class=" container mx-auto mt-10">

            <h2 class="font-black text-center text-3xl mb-10">
                @yield('titulo-page')
            </h2>

            @yield('contenido')

        </main>

        <footer class=" text-center p-5 text-gray-500 uppercase">
            
            Elaborado por Diego Sánchez. {{now()->year}}

        </footer>

        {{-- @livewire('wire-elements-modal') --}}

        @stack('scripts')

    </body>
</html>
