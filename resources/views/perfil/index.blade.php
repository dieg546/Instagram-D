@extends('layouts.base')

@section('titulo-page')
    
    Editando Perfil: {{auth()->user()->username}}

@endsection

@section('contenido')
    
    <div class="md:flex md:justify-center">

        <div class="md:w-1/2  rounded-lg shadow shadow-amber-300 p-6">

            <form action="{{route('perfil.store')}}" class="mt-10 md:mt-0" enctype="multipart/form-data" method="POST">

                @csrf
                <div class=" mb-5">

                    <label for="username" class=" mb-2 block uppercase text-gray-200 font-bold">
                        Username
                    </label>

                    <input 
                        type="text"
                        id="username"
                        name="username"
                        class=" border p-3 rounded-lg w-full bg-zinc-800 {{$errors->has('username') ?  'border-red-500' : 'border-black'}}" 
                        value="{{auth()->user()->username}}"
                    >

                    @error('username')
                        <p class=" bg-red-500 text-white my-2 rounded-lg text-sm text-center p-2">
                            {{$message}}
                        </p>
                    @enderror

                </div>

                <div class=" mb-5">

                    <label for="imagen" class=" mb-2 block uppercase text-gray-200 font-bold">
                        Imagen Perfil
                    </label>

                    <input type="file" name="imagen" id="imagen" accept=".png,.jpg,.jpeg" class="block w-full border border-gray-200 shadow-sm rounded-lg text-sm 
                        dark:bg-neutral-900 dark:border-neutral-700 dark:text-white
                        file:bg-gray-50 file:border-0 file:me-4 file:py-3 file:px-4
                        dark:file:bg-neutral-700 dark:file:text-white"
                    >

                </div>

                <input 
                    type="submit" 
                    value="Guardar Cambios"
                    class=" bg-gray-100 text-black font-bold p-3 rounded-lg w-full shadow-sm hover:shadow-white transition-shadow cursor-pointer"
                >

            </form>

        </div>

    </div>

@endsection