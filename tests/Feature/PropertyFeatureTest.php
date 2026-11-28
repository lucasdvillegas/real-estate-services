<?php

use App\Models\PropertyFeature;
use App\Models\User;
use Illuminate\Support\Facades\Blade;

test('a feature can be created with an icon', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('propertyFeatures.store'), [
            'name' => 'Ascensor',
            'code' => 'ascensor',
            'icon' => 'building-2',
        ])
        ->assertRedirect(route('propertyFeatures.index'));

    expect(PropertyFeature::firstWhere('code', 'ascensor')?->icon)->toBe('building-2');
});

test('the icon is optional', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('propertyFeatures.store'), [
            'name' => 'Ascensor',
            'code' => 'ascensor',
        ])
        ->assertRedirect(route('propertyFeatures.index'));

    expect(PropertyFeature::firstWhere('code', 'ascensor')?->icon)->toBeNull();
});

test('an icon outside the catalog is rejected', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('propertyFeatures.store'), [
            'name' => 'Ascensor',
            'code' => 'ascensor',
            'icon' => 'not-a-lucide-icon',
        ])
        ->assertSessionHasErrors('icon');

    expect(PropertyFeature::where('code', 'ascensor')->exists())->toBeFalse();
});

test('every configured icon exists as a blade component', function () {
    foreach (array_keys(config('feature-icons')) as $icon) {
        expect(Blade::render("<x-lucide-{$icon} />"))->toContain('<svg');
    }
});
