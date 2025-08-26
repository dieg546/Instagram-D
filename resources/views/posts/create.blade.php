@extends('layouts.base')

@section('titulo-page')
    Crear Publicacion
@endsection

@push('styles')
    <link href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css" rel="stylesheet" type="text/css" />
@endpush

@section('contenido')
    
    <div class=" md:flex md:items-center md:justify-center">

        <div class=" md:w-1/2 px-10 flex items-center justify-center"> 
            
            <div class=" p-1 rounded-sm border-2 border-dashed border-white w-2xs flex items-center justify-center">
                <form action="{{route('imagenes.store')}}" method="POST" enctype="multipart/form-data" id="dropzone" class="dropzone border-red border-dashed border-2 w-full h-70 rounded-2xl
                flex flex-col justify-center items-center bg-white text-black font-bold">
                    @csrf
                </form>
            </div>
            
            
        </div>

        <div class=" md:w-1/2">

            <form action="{{route('posts.store')}}" method="POST" novalidate>
                @csrf
                
                @if (session('mensaje'))
                    <p class=" bg-red-500 text-white my-2 rounded-lg text-sm text-center p-2">
                        {{session('mensaje')}}   
                    </p>
                @endif

                <div class=" mb-5">

                    <label for="titulo" class=" mb-2 block uppercase text-gray-200 font-bold">
                        Titulo
                    </label>

                    <input 
                        type="text"
                        id="titulo"
                        name="titulo"
                        placeholder="Ingresa el titulo de tu publicación."
                        class=" p-3 rounded-lg w-full bg-zinc-800 {{$errors->has('titulo') ?  'border-red-500' : 'border-black'}}" 
                        value="{{old('titulo')}}"
                    >

                    @error('titulo')
                        <p class=" bg-red-500 text-white my-2 rounded-lg text-sm text-center p-2">
                            {{$message}}
                        </p>
                    @enderror

                </div>


                <div class=" mb-5">

                    <label for="descripcion" class=" mb-2 block uppercase text-gray-200 font-bold">
                        Descripción
                    </label>

                    <textarea 
                        name="descripcion" 
                        id="descripcion"
                        placeholder="Descripción de la publicación"
                        class=" p-3 rounded-lg w-full bg-zinc-800 {{$errors->has('descripcion') ?  'border-red-500' : 'border-black'}}" 

                    >{{old('descripcion')}}</textarea>

                    @error('descripcion')
                        <p class=" bg-red-500 text-white my-2 rounded-lg text-sm text-center p-2">
                            {{$message}}
                        </p>
                    @enderror

                </div>

                <div class=" mb-5">

                    <input 
                        type="hidden"
                        name="imagen"
                        value="{{old('imagen')}}"
                    >

                    @error('imagen')
                        <p class=" bg-red-500 text-white my-2 rounded-lg text-sm text-center p-2">
                            {{$message}}
                        </p>
                    @enderror

                </div>

                <input 
                    type="submit" 
                    value="Crear Publicación"
                    class=" bg-gray-100 text-black font-bold p-3 rounded-lg w-full shadow-sm hover:shadow-white transition-shadow cursor-pointer"
                >

            </form>

        </div>

    </div>

@endsection