<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class);

        //*Si es que utilizamos una llave foránea diferente a la que Laravel asume por defecto (user_id).
        //*Especificamos primero el nombre de la llave foránea en la tabla relacionada y luego el nombre de la llave primaria en el modelo actual.
        // return $this->belongsTo(User::class, 'user_id', 'id  ');               
    }

    public function address()
    {
        return $this->hasOne(Address::class);
    }
}
