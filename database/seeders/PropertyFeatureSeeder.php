<?php

namespace Database\Seeders;

use App\Models\PropertyFeature;
use Illuminate\Database\Seeder;

class PropertyFeatureSeeder extends Seeder
{
    public function run(): void
    {
        PropertyFeature::factory()->create(['name' => 'Cochera', 'code' => 'cochera', 'icon' => 'car']);
        PropertyFeature::factory()->create(['name' => 'Piscina', 'code' => 'piscina', 'icon' => 'waves']);
        PropertyFeature::factory()->create(['name' => 'Balcón', 'code' => 'balcon', 'icon' => 'fence']);
        PropertyFeature::factory()->create(['name' => 'Patio', 'code' => 'patio', 'icon' => 'trees']);
        PropertyFeature::factory()->create(['name' => 'Parrilla', 'code' => 'parrilla', 'icon' => 'flame']);
    }
}
