<?php

use App\Http\Controllers\PostController;
use App\Models\Categoria;
use App\Models\Course;
use App\Models\Post;
use App\Models\Profile;
use Illuminate\Support\Facades\Route;
use App\Models\User;


Route::get('/', function () {
    return view('welcome');
});




Route::resource('posts', PostController::class);


Route::get('/pruebas', function () {
    //*Asumimos que me llega la información de un formulario.
    // $data = [
    //     'id' => 13,
    //     'nombre' => 'Categoria 2'
    // ];
    // return Categoria::create($data);

    // //*Hacemos uso del update con asignación masiva para actualizar un registro.
    // $user = User::find(100);
    // $user->update(['name' => 'Daniel Yair']);
    // return $user;

    //*Eliminamos un registro de la base de datos.
    // $user = User::find(100)->delete();
    // return "Usuario eliminado correctamente";

    //*Obtenemos el perfil de un usuario en base a un método definido en el modelo User que obtiene su relación mediante un llave fk.
    // $user = User::find(1);
    // return $user->profile; // Asumiendo que hay una relación definida en el modelo User para acceder al perfil.

    //*Obtenemos el usuario al que pertenece un perfil en base a un método definido en el modelo Profile que obtiene su relación mediante una llave fk.
    // return Profile::find(1)->user; // Asumiendo que hay una relación definida en el modelo Profile para acceder al usuario.

    //*Obtenemos los posts de una categoría específica.
    // $categoria = Categoria::find(2);
    // return $categoria->posts;

    // return Post::find(2)->categoria; // Asumiendo que hay una relación definida en el modelo Post para acceder a la categoría.

    //*Obtenemos la dirección asociada a un perfil mediante hasOneThorough.
    // return User::find(1)->address; // Asumiendo que hay una relación definida en el modelo Profile para acceder a la dirección.


    //*Obtenemos las lecciones de un curso específico con hasManyThorugh.
    // return Course::find(2)->lessons; // Asumiendo que hay una relación definida en el modelo Course para acceder a las lecciones a través de las secciones.

    //*Obtenemos la imagen asociada a un post mediante una relación polimórfica.
    // return Post::find(2)->image; // Asumiendo que hay una relación definida en el modelo Post para acceder a la imagen mediante una relación polimórfica.

    //*Obtenemos los comentarios asociados a un post mediante una relación polimórfica uno a muchos.
    return Post::find(2)->comments; // Asumiendo que hay una relación definida en el modelo Post para acceder a los comentarios mediante una relación polimórfica.
});
