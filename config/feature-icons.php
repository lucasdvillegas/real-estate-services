<?php

/*
|--------------------------------------------------------------------------
| Feature icons
|--------------------------------------------------------------------------
|
| Lucide icons available when creating a property feature. The keys are the
| icon names stored in property_features.icon and rendered on the public site;
| the values are the labels shown in the panel picker.
|
| The admin picker in resources/js/components/FeatureIconPicker.vue reads this
| list through Inertia, and resources/js/components/FeatureIcon.vue maps the
| same names to @lucide/vue components. A name missing there falls back to the
| generic icon.
|
*/

return [
    'bed-double' => 'Dormitorios',
    'bath' => 'Baños',
    'car' => 'Cochera',
    'ruler' => 'Superficie',
    'sofa' => 'Living',
    'utensils' => 'Cocina',
    'waves' => 'Piscina',
    'trees' => 'Jardín o patio',
    'flame' => 'Parrilla',
    'fence' => 'Balcón o terraza',
    'washing-machine' => 'Lavadero',
    'snowflake' => 'Aire acondicionado',
    'sun' => 'Luminoso',
    'wifi' => 'Internet',
    'warehouse' => 'Depósito',
    'building-2' => 'Edificio',
    'briefcase' => 'Oficina',
    'store' => 'Local',
    'dog' => 'Apto mascotas',
    'shield-check' => 'Seguridad',
    'dumbbell' => 'Gimnasio',
    'sparkles' => 'Amenities',
    'circle-dot' => 'Genérico',
];
