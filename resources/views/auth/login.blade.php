@extends('layouts.base')

@section('titulo-page')
    Inicio Sesión.
@endsection

@section('contenido')

    <div class=" md:flex md:justify-center md:gap-10 md:items-center">

        <div class=" md:w-6/12">

            <img src="{{asset('img/login.jpg')}}" alt="imagen login">

        </div>

        <div class=" md:w-4/12">

            
            <form action="{{route('login')}}" method="POST">
                @csrf
                
                @if (session('mensaje'))
                    <p class=" bg-red-500 text-white my-2 rounded-lg text-sm text-center p-2">
                        {{session('mensaje')}}   
                    </p>
                @endif

                <div class=" mb-5">

                    <label for="username" class=" mb-2 block uppercase text-gray-200 font-bold">
                        Username
                    </label>

                    <input 
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Ingresa tu Nombre de Usuario"
                        class=" p-3 rounded-lg w-full bg-zinc-800 {{$errors->has('username') ?  'border-red-500' : 'border-black'}}" 
                        value="{{old('username')}}"
                    >

                    @error('username')
                        <p class=" bg-red-500 text-white my-2 rounded-lg text-sm text-center p-2">
                            {{$message}}
                        </p>
                    @enderror

                </div>

                <div class=" mb-5">

                    <label for="password" class=" mb-2 block uppercase text-gray-200 font-bold">
                        Contraseña
                    </label>

                    <input 
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingresa tu Contraseña de Registro"
                        class=" p-3 rounded-lg w-full bg-zinc-800 {{$errors->has('password') ? 'border-red-500' : 'border-black'}}" 
                    >
                    
                    @error('password')
                        <p class=" bg-red-500 text-white my-2 rounded-lg text-sm text-center p-2">
                            {{$message}}
                        </p>
                    @enderror

                </div>

                <input 
                    type="submit" 
                    value="Iniciar Sesion"
                    class=" bg-gray-100 text-black font-bold p-3 rounded-lg w-full shadow-sm hover:shadow-white transition-shadow cursor-pointer"
                >

            </form>
            

        </div>


    </div>

@endsection