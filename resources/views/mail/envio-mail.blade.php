@extends('layouts.base')

@section('titulo-page')
    
    visualizando mails prueba

@endsection

@section('contenido')

    <h1>Subject: {{$subject}}</h1>
    <h1>Message: {{$mailMessage}}</h1>
    
@endsection