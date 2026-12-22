<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonData = file_get_contents(env('APP_TEMP') . 'ex2627.json');
        $c = json_decode($jsonData, true);
        try {
            foreach ($c['categories'] as $category) {  // CORRECCIO: no te funciona xq no existe esta etiqueta en el JSON
                Category::create([
                    'name' => $category['name']
                ]);
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
