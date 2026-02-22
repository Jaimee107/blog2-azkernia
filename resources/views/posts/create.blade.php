@extends('layout')

@section('title', 'Crear Nuevo Informe')

@section('content')
    <h1>Crear Nuevo Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <label for="titulo">Título:</label>
        <input type="text" name="titulo" id="titulo" required>

        <label for="contenido">Contenido:</label>
        <textarea name="contenido" id="contenido" rows="5" required></textarea>

        <button type="submit">Guardar Informe</button>
    </form>

    <br>
    <a href="{{ route('posts.index') }}">Cancelar y volver</a>
@endsection