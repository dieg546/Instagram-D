@extends('layouts.base')

@section('titulo-page')
    
    Creación Historia.

@endsection

@push('styles')
    <link href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css" rel="stylesheet" type="text/css" />
@endpush

@section('contenido')
    
    <div class=" md:flex md:items-center md:justify-center ">

        <div class=" md:w-1/2 px-10 flex items-center justify-center flex-col"> 
            
            <div class=" p-1 rounded-sm border-2 border-dashed border-white w-2xs flex items-center justify-center">
                <form action="{{route('imagenesh.store')}}" method="POST" enctype="multipart/form-data" id="dropzone" class="dropzone border-red border-dashed border-2 w-full h-70 rounded-2xl
                flex flex-col justify-center items-center bg-white text-black font-bold">
                    @csrf
                </form>
            </div> 
            

            <div class=" mt-5">
                <form action="{{route('historia.store')}}" method="POST" novalidate>
                    @csrf

                    <input 
                        type="hidden"
                        name="imagen"
                        value=""
                    >

                    <button type="submit" class=" p-3 bg-blue-600 font-black text-white rounded-2xl">
                        Subir Historia
                    </button>

                </form>
            </div>
            

        </div>

    </div>

@endsection