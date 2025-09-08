<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /* DB::table('users')->insert([
            'name' => 'Ante Antić',
            'email' => 'ante@ante.com',
            'password' => bcrypt('1234')
        ]); */

        DB::table('posts')->insert([
            'title'=> 'Novi naslov',
            'content' => 'Novi content',
            'user_id' => 1
        ]);
         
        DB::table('posts')->insert([
            'title'=> 'Novi naslov2',
            'content' => 'Novi content2',
            'user_id' => 1
        ]);
         
        DB::table('posts')->insert([
            'title'=> 'Novi naslov3',
            'content' => 'Novi content3',
            'user_id' => 1
        ]);
    }
}
