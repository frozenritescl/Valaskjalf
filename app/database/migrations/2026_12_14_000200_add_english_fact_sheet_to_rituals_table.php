<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COLUMNS = ['origin_en' => 191, 'released_en' => 191, 'recording_en' => 191, 'lineup_en' => 500, 'cover_credit_en' => 191];

    public function up(): void
    {
        Schema::table('rituals', function (Blueprint $table) {
            foreach (self::COLUMNS as $column => $length) {
                if (! Schema::hasColumn('rituals', $column)) {
                    $table->string($column, $length)->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        $existing = array_values(array_filter(array_keys(self::COLUMNS), fn (string $c) => Schema::hasColumn('rituals', $c)));

        if ($existing !== []) {
            Schema::table('rituals', fn (Blueprint $table) => $table->dropColumn($existing));
        }
    }
};
