<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; //DB
use Illuminate\Support\Facades\Hash; //Hash（暗号化）

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DB::table('users')->insert([
            'username' => 'テスト 太郎',
            'email' => 'test@test.com',
            'password' => Hash::make('abcdefgh'),
        ]);
    }
}
