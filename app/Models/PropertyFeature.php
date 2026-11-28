<?php

namespace App\Models;

use Database\Factories\PropertyFeatureFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PropertyFeature extends Model
{
    /** @use HasFactory<PropertyFeatureFactory> */
    use HasFactory;

    protected $table = 'property_features';

    protected $fillable = [
        'name',
        'code',
        'icon',
    ];

    public function properties(): BelongsToMany
    {
        return $this->belongsToMany(Property::class, 'property_property_feature');
    }

    public function isInUse(): bool
    {
        return $this->properties()->exists();
    }
}
