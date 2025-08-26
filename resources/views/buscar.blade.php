@extends('layouts.base')

@section('titulo-page')
    
    Búsqueda de Usuario

@endsection

@section('contenido')
    
    <div class="w-full flex flex-col justify-center items-center">

        <div class=" w-1/2 h-100 bg-zinc-800 rounded-lg p-5 flex flex-col overflow-y-auto">
            
            <livewire:barra-busqueda />

        </div>

    </div>

@endsection