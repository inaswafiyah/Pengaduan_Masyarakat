<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categorys')->insert( array(
            array(
                'category'=> 'Lingkungan',
                'slug'=> 'lingkungan'
            ),
            array(
                'category'=> 'Sampah Bau',
                'slug'=> 'sampah-bau'
            ),

        ));
    }
}
