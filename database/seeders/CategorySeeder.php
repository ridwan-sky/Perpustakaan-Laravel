<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 

class CategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['category' => 'Novel'],
            ['category' => 'Komik'],
            ['category' => 'Pendidikan'],
            ['category' => 'Teknologi'],
            ['category' => 'Sejarah'],
        ];

        DB::table('categories')->insert($data);
    }
}