<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Categoria;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Section;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        //*A cada usuario creado con el factory, le creamos un Profile.
        //*Usamos un seeder externo para crear los usuarios y sus perfiles.
        $this->call(UserSeeder::class);

        Categoria::factory(10)->create();


        Post::factory(50)->create()->each(function ($post) {
            //* Accedemos al método image del modelo Post para crear una imagen asociada a cada post.
            //* Esto se hace mediante una relación polimórfica.
            //* La relación se define en el modelo Post mediante el método morphOne.
            $post->image()->create([
                'url' => 'https://example.com/image.jpg', // URL de ejemplo, puedes cambiarla según sea necesario
            ]);
            $post->comments()->createMany([
                ['body' => 'Comentario 1 del post ' . $post->id],
                ['body' => 'Comentario 2 del post ' . $post->id],
            ]);
        });

        Course::factory(2)->create();
        Section::factory(6)->create();
        Lesson::factory(15)->create();


        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
