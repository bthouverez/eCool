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
                'id' => '1',
                'name' => 'Marion Bêche',
                'email' => 'marion.beche@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$10$MLbEzg26kCE4I0CXM4r5duAeiKxNYmEs4sX1/5WUR7Jn99z/..jEa',
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2021-03-20 20:57:59',
                'updated_at' => '2021-03-20 20:57:59',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
            ),
        ));
        
        
    }
}