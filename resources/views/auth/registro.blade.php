@extends('layouts.base')

@section('titulo-page')
    Registro Usuario.
@endsection

@section('contenido')

    <div class=" md:flex md:justify-center md:gap-10 md:items-center">

        <div class=" md:w-6/12">

            <img src="{{asset('img/registrar.jpg')}}" alt="imagen registro" >

        </div>

        <div class=" md:w-4/12">

            
            <form action="{{route('register')}}" method="POST">
                @csrf
                <div class=" mb-5">

                    <label for="name" class=" mb-2 block uppercase text-gray-200 font-bold">
                        Nombre
                    </label>

                    <input 
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Ingresa tu Nombre"
                        class=" border p-3 rounded-lg w-full bg-zinc-800 {{$errors->has('name') ?  'border-red-500' : 'border-black'}}" 
                        value="{{old('name')}}"
                    >

                    @error('name')
                        <p class=" bg-red-500 text-white my-2 rounded-lg text-sm text-center p-2">
                            {{$message}}
                        </p>
                    @enderror

                </div>


                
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

                    <label for="email" class=" mb-2 block uppercase text-gray-200 font-bold">
                        Email
                    </label>

                    <input 
                        type="text"
                        id="email"
                        name="email"
                        placeholder="Ingresa tu Email de Registro"
                        class=" p-3 rounded-lg w-full bg-zinc-800 {{$errors->has('email') ? 'border-red-500' : 'border-black'}}" 
                        value="{{old('email')}}"
                    >

                    @error('email')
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

                <div class=" mb-5">

                    <label for="password_confirmation" class=" mb-2 block uppercase text-gray-200 font-bold">
                        Repetir Contraseña
                    </label>

                    <input 
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Repite tu Contraseña de Registro"
                        class=" p-3 rounded-lg w-full bg-zinc-800" 
                    >

                </div>

                <input 
                    type="submit" 
                    value="Crear Cuenta"
                    class=" bg-gray-100 text-black font-bold p-3 rounded-lg w-full shadow-sm hover:shadow-white transition-shadow cursor-pointer"
                >

            </form>
            

        </div>


    </div>

@endsection