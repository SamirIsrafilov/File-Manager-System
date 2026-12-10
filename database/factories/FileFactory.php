<?php

namespace Database\Factories;


use App\Models\Folder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\File>
 */
class FileFactory extends Factory
{


    public function definition(): array
    {
$extension=fake()->randomElement(['pdf','doc','docx','xls','xlsx','jpg','jpeg','png','webp','txt']);

        $mimeTypes= [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'txt' => 'text/plain',
        ];

        $storedName=Str::uuid() . '.' . $extension;


        return [
            'user_id'=>User::factory(),
            'folder_id'=>null,
            'original_name'=>fake()->words(3,true) . '.' . $extension,
            'stored_name'=>$storedName,
            'path'=>'uploads/fake/' . $storedName,
            'mime_type'=>$mimeTypes[$extension],
            'extension'=>$extension,
            'size'=>fake()->numberBetween(1_000, 5_000_000),
            'created_at'=>fake()->dateTimeBetween('-3 months', 'now'),

        ];
    }
}
