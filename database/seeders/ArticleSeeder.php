<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

use App\Models\Article as ArticleModel;
use App\Models\Category as CategoryModel;
use App\Models\Writer as WriterModel;
use Illuminate\Types\Model\Article;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for($i = 1; $i <= 10; $i++){
            $writer = WriterModel::create([
                'writer_name'   => $faker->name,
                'profile' => 'img/Profile/Profile'.$i.'.webp',
                'job_position'  => $faker->jobTitle,
            ]);

            $articleCount = rand(3,6);
            for($j = 1; $j <= $articleCount; $j++){
                ArticleModel::create([
                    'writer_id'      => $writer->id,
                    'category_id'    => rand(1,2),
                    'article_title'  => $faker->sentence(6),
                    'materials'      => $faker->text(200),
                    'image'         => 'img/Articles/Img'.$i.'_'.$j.'.webp',
                ]);
            }
        }
    }
        
}
