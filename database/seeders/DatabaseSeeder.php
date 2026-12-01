<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Jiri;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(2)->create();

        User::factory()->create([
            'name' => 'Dominique Vilain',
            'email' => 'dominique.vilain@jiri.be',
            'password' => config('app.seeder_password'),
        ]);

        $user = User::factory()->create([
            'name' => 'Mohamed Camara',
            'email' => 'mohamed.camara@jiri.be',
            'password' => config('app.seeder_password'),
        ]);

        Jiri::factory(4)->for($user)->create();
        Contact::factory(8)->for($user)->create();
        Project::factory(6)->for($user)->create();
    }
}
