<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->delete();

        $users = [
            ['id' => 1, 'name' => 'Aidan Degiorgio',      'email' => 'aidan@example.com',  'phone' => '+356 7912 4587'],
            ['id' => 2, 'name' => 'Yanik Galea', 'email' => 'yanik@example.com',  'phone' => '+356 9945 2210'],
            ['id' => 3, 'name' => 'Clyde Bongailas',      'email' => 'clyde@example.com',   'phone' => '+356 7781 3065'],
            ['id' => 4, 'name' => 'Dion Abela',  'email' => 'dion@example.com',  'phone' => '+356 9921 7748'],
            ['id' => 5, 'name' => 'Ellezia Cardona',    'email' => 'ellezia@example.com', 'phone' => '+356 7934 6612'],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert($user + [
                'email_verified_at' => null,
                'password'          => 'userpass',
                'remember_token'    => null,
                'created_at'        => null,
                'updated_at'        => null,
            ]);
        }
    }
}