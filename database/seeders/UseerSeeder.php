<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UseerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert( array (
            array(
                'name'=> 'Admin Jay',
                'email'=> 'admin@gmail.com',
                'phone'=> '081234567',
                'nik'=> '081234567',
                'role'=> 1,
                'jenis_kelamin'=> 'L',
                'password'=> bcrypt('123456')
            ),
            array(
                'name'=> 'User pia',
                'email'=> 'pia@gmail.com',
                'phone'=> '8788767',
                'nik'=> '990099',
                'role'=> 2,
                'jenis_kelamin'=> 'L',
                'password'=> bcrypt('123456')
            ),
            
            ));
    }
}
