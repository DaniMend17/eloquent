<x-layout>
    <form action="{{ route('posts.update', $post->id) }}" method="POST">

        {{-- Agregamos un token de protección al formulario. --}}
        @csrf
        {{-- Método PUT para actualizar el post --}}
        {{-- Laravel no soporta el método PUT directamente en los formularios, por lo que usamos un campo oculto --}}
        @method('PUT')

        <div>
            <label for="">
                Titulo del post
            </label>
            <input type="text" name="title" id="" value="{{ old('title', $post->title) }}">
            {{-- Mostramos el mensaje de error si la validación falla para el campo 'title'. --}}
            @error('title')
                <small style="color: red">{{ $message }}</small>
            @enderror
        </div>
        <div>
            <label for="">
                Contenido del post
            </label>
            <textarea name="body" id="" cols="30" rows="10">
                {{ old('body', $post->body) }}
            </textarea>
            {{-- Mostramos el mensaje de error si la validación falla para el campo 'body'. --}}
            @error('body')
                <small style="color: red">{{ $message }}</small>
            @enderror
        </div>
        <div>
            <label for="">
                categoria del post
            </label>
            <select name="categoria_id" id="">
                @foreach ($categories as $category)
                    <option @selected(old('categoria_id', $post->categoria_id) == $category->id) value="{{ $category->id }}">{{ $category->nombre }}</option>
                @endforeach
            </select>
            @error('categoria_id')
                {{-- Mostramos el mensaje de error si la validación falla para el campo 'categoria_id'. --}}
                <small style="color: red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <button type="submit">
                Actualizar post
            </button>
        </div>
    </form>

</x-layout>
