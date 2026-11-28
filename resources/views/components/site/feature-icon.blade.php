@props(['icon' => null, 'code' => null])

@php
    // Features created before the icon column only have a code.
    $legacy = match ($code) {
        'ambientes', 'cuartos', 'dormitorios' => 'bed-double',
        'bano', 'banos' => 'bath',
        'cochera', 'cocheras' => 'car',
        'piscina' => 'waves',
        'balcon' => 'fence',
        'patio' => 'trees',
        'parrilla' => 'flame',
        default => null,
    };

    $name = $icon ?: $legacy;
    $name = $name && array_key_exists($name, config('feature-icons')) ? $name : 'circle-dot';
@endphp

<x-dynamic-component :component="'lucide-'.$name" {{ $attributes }} />
