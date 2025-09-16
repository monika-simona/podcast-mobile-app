<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Podcast;
use App\Models\Episode;


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {;
        User::factory()->count(10)->create();

        // KREIRANJE PODKASTA ZA AUTORE
        Podcast::factory()->count(20)->create();

        //KREIRANJE EPIZODE ZA PODKSATE
        Podcast::all()->each(function ($podcast) {
            Episode::factory()->count(rand(1, 5))->create([
                'podcast_id' => $podcast->id,
            ]);
        });
        
        
    }
}
