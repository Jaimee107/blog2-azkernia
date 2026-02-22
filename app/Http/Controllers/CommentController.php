<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Guarda un nuevo comentario asociado a un post.
     */
    public function store(Request $request, Post $post)
    {
        // Validamos la entrada de datos 
        $validated = $request->validate([
            'autor' => 'required|string|max:255',
            'contenido' => 'required|string|min:5',
        ]);

        // Creamos el comentario usando la relación del modelo
        $post->comments()->create($validated);

        // Redirigimos al usuario al post con un mensaje de éxito
        return redirect()->route('posts.show', $post)->with('success', 'Comentario añadido correctamente.');
    }
}