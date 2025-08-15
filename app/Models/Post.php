<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'body',
        'categoria_id',
    ];
    // protected $guarded = ['id', 'created_at', 'updated_at'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function image()
    {
        //*Decimos que una imagen puede pertenecer a un Post.
        //* Esto se hace mediante una relación polimórfica con el método morphOne.
        //*Donde el primer parametro es el nombre del módelo de la relación polimórfica y el segundo es el nombre del campo que contiene la relación.
        return $this->morphOne(Image::class, 'imageable');
    }

    //*Definimos la relación polimórfica para los comentarios la cual es uno a muchos.
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
