<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;


class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Resistencia Electrica Modelo X100',
            'description' => 'Resistencia electrica de alta eficiencia para aplicaciones industriales.',
            'price' => 49.99,
            'stock' => 150,
        ]);

        Product::create([
            'name' => 'Sensor de Temperatura T200',
            'description' => 'Sensor de temperatura digital con alta precision y respuesta rapida.',
            'price' => 29.99,
            'stock' => 300,
        ]);

        //Product::factory()->count(50)->create();
    }
}
