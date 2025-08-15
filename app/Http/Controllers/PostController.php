<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Categoria;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //* Obtenemos todos los posts ordenados por fecha de creación de forma descendente y paginados.
        $posts = Post::latest()->paginate();
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categoria::all();
        return view('posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    //* Validamos los datos del formulario utilizando el PostRequest para no tener que escribir la validaciones dentro del método.
    public function store(PostRequest $request)
    {
        //* Validamos los datos del formulario dentro del método.
        // $request->validate([
        //     'title' => 'required',
        //     'body' => 'required',
        //     'categoria_id' => 'required',
        // ]);

        //* Agrego registro a la base de datos y redirijo a la lista de posts.
        Post::create($request->all());
        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($post)
    {
        $post = Post::find($post);
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $post)
    {
        $categories = Categoria::all();
        $post = Post::find($post);
        return view('posts.edit', compact(['categories', 'post']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $post)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required',
            'categoria_id' => 'required',
        ]);
        Post::find($post)->update($request->all());
        return redirect()->route('posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $post)
    {
        Post::find($post)->delete();
        return redirect()->route('posts.index');
    }
}
