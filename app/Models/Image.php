<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];


    //**Definimos el método imageable para establecer la relación polimórfica.
    //* Este método permite que la imagen pueda pertenecer a diferentes modelos, como Post, Book, etc.
    //* La relación se define mediante el método morphTo() que es proporcionado por Eloquent.
    //* El método morphTo() permite que el modelo Image se relacione con diferentes modelos sin necesidad de definir una relación específica para cada uno.
    public function imageable()
    {
        return $this->morphTo();
    }
}
