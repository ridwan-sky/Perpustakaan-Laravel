<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookshelfSeeder extends Seeder
{
    public function run()
    {
        DB::table('bookshelves')->insert([
            ['code' => 'A1', 'name' => 'Rak A1'],
            ['code' => 'A2', 'name' => 'Rak A2'],
            ['code' => 'B1', 'name' => 'Rak B1'],
            ['code' => 'B2', 'name' => 'Rak B2'],
            ['code' => 'C1', 'name' => 'Rak C1'],
        ]);
    }
}