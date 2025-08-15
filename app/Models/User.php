<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    //*Especificar el nombre de la tabla si es diferente al plural de la clase.
    protected $table = 'users';

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);

        //*Si es que utilzamos una llave foránea diferente a la que Laravel asume por defecto (user_id).
        //*Especificamos primero el nombre de la llave foránea en la tabla relacionada y luego el nombre de la llave primaria en el modelo actual.
        return $this->hasOne(Profile::class, 'user_id', 'id');
    }

    public function address()
    {
        //*El primer parametro es la clase a la que queremos llegar y el segundo es la clase intermedia por la cual tenemos que pasar
        //*para llegar a la relación.
        return $this->hasOneThrough(Address::class, Profile::class);

        // return $this->hasOneThrough(Address::class, Profile::class, 'user_id', 'profile_id', 'id', 'id');
    }
}
