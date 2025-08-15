<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Categoria extends Model
{
    //* Habilitamos el uso de factories en el modelo.
    use HasFactory;

    //* Habilitamos la asignación masiva
    //* para el campo 'nombre' o los campos que queramos.
    protected $fillable = ['nombre'];

    //* Especificamos los campos que no queremos que sean asignables masivamente.
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
