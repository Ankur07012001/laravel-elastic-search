<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Article;
use Illuminate\Support\Str;


class ArticleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for ($count = 0; $count < 50; $count++) {
            DB::table('articles')->insert([
                'title' => Str::random(10),
                'body'  => Str::random(100),
                'tags' =>  Str::random(4),

            ]);
        }

        // $faker = Article::factory()->create();

        // for ($i = 0; $i < 50; $i++) {
        //     Article::create([
        //         'title' => $faker->sentence(3),
        //         'body' => $faker->paragraph(6),
        //         'tags' => join(',', $faker->words(4))
        //     ]);
        // }
    }
}
