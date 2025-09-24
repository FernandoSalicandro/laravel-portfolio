<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $types = [
            'Frontend',
            'Backend',
            'Fullstack'
        ];

      for($i=0; $i<count($types); $i++) {
        $type = new Type();
        $type->name = $types[$i];
        $type->save();
      }
    }
}
