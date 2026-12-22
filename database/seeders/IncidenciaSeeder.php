<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Incidencia;

class IncidenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        try {
            foreach (['pivot'] as $incidencia) {
                $jsonData = file_get_contents(env('APP_TEMP') . $incidencia . '.json');
                $incidencias = json_decode($jsonData, true);
                foreach ($incidencias as $incidencia) {  // CORRECCIO: no escoges bien el nombre de la etiqueta del JSON
                    Incidencia::create([
                        'description' => $incidencia['name'],
                        'status' => $incidencia['status'],
                        'priority' => $incidencia['priority'],
                        'user_id' => $incidencia['user_id'],
                        'category_id' => $incidencia['category_id']
                    ]);
                }
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
