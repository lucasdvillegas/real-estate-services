<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lucide icon for the features that already exist, so cards keep their
     * current look until someone picks another one from the panel.
     */
    private const LEGACY_ICONS = [
        'cuartos' => 'bed-double',
        'bano' => 'bath',
        'cochera' => 'car',
        'piscina' => 'waves',
        'balcon' => 'fence',
        'patio' => 'trees',
        'parrilla' => 'flame',
    ];

    public function up(): void
    {
        Schema::table('property_features', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('code');
        });

        foreach (self::LEGACY_ICONS as $code => $icon) {
            DB::table('property_features')
                ->where('code', $code)
                ->update(['icon' => $icon]);
        }
    }

    public function down(): void
    {
        Schema::table('property_features', function (Blueprint $table) {
            $table->dropColumn('icon');
        });
    }
};
