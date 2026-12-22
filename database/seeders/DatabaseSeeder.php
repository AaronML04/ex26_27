<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;



class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        Model::reguard(); // Activar la protecció d'assignació massiva $fillable[] i $guarded[]


        $this->command->info('Executant Seeders ...');
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,  // CORRECCIO: lees 3 veces el JSON, fijate en la solucion
            // CategorySeeder::class,
            // IncidenciaSeeder::class,
        ]);

        $this->command->info('Executant Factories ...');
        User::factory(100)->create();
    }
}
