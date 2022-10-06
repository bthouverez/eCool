<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        if(env('APP_DEMO')) {
            $u = new User();
            $u->email = 'test@mail.com';
            $u->name = 'Test';
            $u->password = Hash::make(env('DB_PASSWORD'));
            $u->save();

        } else {
            $u = new User();
            $u->email = 'marion.beche@gmail.com';
            $u->name = 'Yuli';
            $u->password = Hash::make('955838doliE');
            $u->save();
        }


        $this->call(NotionsSeeder::class);
        $this->call(EnvelopesSeeder::class);
        $this->call(BlocsSeeder::class);
        $this->call(SentencesSeeder::class);
    }
}
