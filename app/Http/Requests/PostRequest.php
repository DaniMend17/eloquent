<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        //*Cambiamos el valor a true para permitir que cualquier usuario pueda hacer esta petición.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required',
            'body' => 'required',
            //* exists:: el primer parámetro es el nombre de la tabla y el segundo es el nombre de la columna en el que debe existir el valor.
            'categoria_id' => 'required | exists:categorias,id', // Aseguramos que la categoría exista en la base de datos.
        ];
    }
}
