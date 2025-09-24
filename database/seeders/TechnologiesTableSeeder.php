<?php

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Generator as Faker;

class TechnologiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        //
        $technologies = [
            'Html', 
            'Css',
            'Javascript',
            'Php',
            'MySql',
            'React',
            'Node.js',
            'Laravel',
        ];

        for($i=0;$i<count($technologies);$i++){
            $technology = new Technology();
            $technology->name = $technologies[$i];
            $technology->color = $faker->hexColor();

            $technology->save();
        }
    }
}
