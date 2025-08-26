<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @vite('resources/css/app.css')
        <title>InstagramD - @yield('titulo-page')</title>
        
    </head>
    <body class=" bg-zinc-900 text-white">

        <header class=" p-5 border-b">

            <div class=" container mx-auto flex justify-between items-center">

                <h1 class=" text-4xl font-bold">InstagramD</h1>

                <nav class=" flex gap-5">

                    <a class=" font-bold uppercase text-gray-300" href="#">Iniciar Sesión</a>
                    <a class=" font-bold uppercase text-gray-300" href="/registrar-usuario">Registro</a>

                </nav>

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

    </body>
</html>
