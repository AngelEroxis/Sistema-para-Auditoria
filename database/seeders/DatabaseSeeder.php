<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(RoleSeeder::class);
        $this->call(UserSeeder::class);
        \App\Models\Reunion::create([
            'reunion'=>'<iframe allow="camera; microphone; fullscreen; display-capture; autoplay" src="https://meet.jit.si/GiantNeighboursEmphasizeClosely" style="height: 50rem; width: 100%; border: 0px;"></iframe>'
        ]);
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
