@extends('layout')

@section('title', 'Listado de Informes - Azkernia')

@section('content')
    <h1>Listado de Posts</h1>
    
    <a href="{{ route('posts.create') }}" class="button" style="margin-bottom: 20px; display: inline-block;">Crear nuevo post</a>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <ul>
        @foreach ($posts as $post)
            <li style="border-bottom: 1px solid #ccc; padding: 10px 0;">
                <a href="{{ route('posts.show', $post) }}"><strong>{{ $post->titulo }}</strong></a>

                <div style="margin-top: 10px;">
                    <a href="{{ route('posts.edit', $post) }}" class="button" style="background-color: #ffc107; color: black; padding: 5px 10px; font-size: 0.8em;">Editar</a>

                    <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Estás seguro?')" style="background-color: #dc3545; padding: 5px 10px; font-size: 0.8em;">Eliminar</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>

    <div style="margin-top: 20px;">
        {{ $posts->links() }}
    </div>
@endsection