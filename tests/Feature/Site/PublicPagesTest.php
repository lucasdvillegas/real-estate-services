<?php

use App\Models\OperationType;
use App\Models\Property;
use App\Models\PropertyType;

test('home page renders', function () {
    $this->get(route('home'))->assertOk();
});

test('about page renders', function () {
    $this->get(route('about'))
        ->assertOk()
        ->assertSee('Nosotros');
});

test('properties page renders', function () {
    $this->get(route('site.properties.index'))
        ->assertOk()
        ->assertSee('Propiedades');
});

test('properties page filters by operation', function () {
    $propertyType = PropertyType::factory()->create(['name' => 'Casa', 'code' => 'casa']);
    $sale = OperationType::factory()->create(['name' => 'Venta', 'code' => 'venta']);
    $rent = OperationType::factory()->create(['name' => 'Alquiler', 'code' => 'alquiler']);

    $forSale = Property::factory()->create([
        'title' => 'Casa en venta - Palermo',
        'property_type_id' => $propertyType->id,
    ]);
    $forSale->operations()->create([
        'operation_type_id' => $sale->id,
        'price' => 150000,
        'currency' => 'USD',
        'status' => 'en_venta',
    ]);

    $forRent = Property::factory()->create([
        'title' => 'Casa en alquiler - Belgrano',
        'property_type_id' => $propertyType->id,
    ]);
    $forRent->operations()->create([
        'operation_type_id' => $rent->id,
        'price' => 1200,
        'currency' => 'USD',
        'status' => 'en_alquiler',
    ]);

    $this->get(route('site.properties.index', ['operacion' => 'venta']))
        ->assertOk()
        ->assertSee('Casa en venta - Palermo')
        ->assertDontSee('Casa en alquiler - Belgrano');
});

test('property detail page renders', function () {
    $propertyType = PropertyType::factory()->create(['name' => 'Casa', 'code' => 'casa']);
    $property = Property::factory()->create([
        'title' => 'Casa con jardin',
        'property_type_id' => $propertyType->id,
    ]);

    $this->get(route('site.properties.show', $property->slug))
        ->assertOk()
        ->assertSee('Casa con jardin');
});

test('unknown property slug returns a 404', function () {
    $this->get('/propiedades/no-existe')->assertNotFound();
});
