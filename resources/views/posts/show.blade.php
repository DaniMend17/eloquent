<x-layout>

    <a href="{{ route('posts.edit', $post->id) }}"> Editar </a>
    <h1>{{ $post->title }}</h1>
    {{-- Accedo a la categoria debido al método que tengo en mi modelo --}}
    <div>{{ $post->body }}</div>
    <p> {{ $post->categoria->nombre }} </p>

    <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
        @csrf
        {{-- Método DELETE para eliminar el post --}}
        {{-- Laravel no soporta el método DELETE directamente en los formularios, por lo que usamos un campo oculto --}}
        @method('DELETE')
        <button style="color: red">Eliminar post</button>
    </form>

</x-layout>
