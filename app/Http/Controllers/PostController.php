<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Mostrar el listado
    public function index()
    {
        $posts = Post::latest()->paginate(5); 
        return view('posts.index', compact('posts'));
    }

    // Mostrar el formulario de creación
    public function create()
    {
        return view('posts.create');
    }

    // Guardar el nuevo post
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'contenido' => 'required',
        ]);

        Post::create($request->all());
        return redirect()->route('posts.index')->with('success', 'Post creado exitosamente');
    }

    // Mostrar un post específico
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    // Mostrar formulario de edición
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    // Actualizar el post
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'contenido' => 'required',
        ]);

        $post->update($request->all());
        return redirect()->route('posts.index')->with('success', 'Post actualizado exitosamente');
    }

    // Eliminar el post
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post eliminado exitosamente');
    }
}
