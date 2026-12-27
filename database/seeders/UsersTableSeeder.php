<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('users')->delete();
        
        \DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Aidan Borg',
                'email' => 'aidan@example.com',
                'email_verified_at' => NULL,
                'password' => 'userpass',
                'remember_token' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Maria Camilleri',
                'email' => 'maria@example.com',
                'email_verified_at' => NULL,
                'password' => 'userpass',
                'remember_token' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Luke Vella',
                'email' => 'luke@example.com',
                'email_verified_at' => NULL,
                'password' => 'userpass',
                'remember_token' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'Sarah Farrugia',
                'email' => 'sarah@example.com',
                'email_verified_at' => NULL,
                'password' => 'userpass',
                'remember_token' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'Daniel Grech',
                'email' => 'daniel@example.com',
                'email_verified_at' => NULL,
                'password' => 'userpass',
                'remember_token' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
        ));
        
        
    }
}