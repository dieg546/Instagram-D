@extends('layouts.base')

@section('titulo-page')
    
    Chat: {{$user->name}}

@endsection

@section('contenido')
    
    @livewire('chat',['userId'=>$user->id])

@endsection