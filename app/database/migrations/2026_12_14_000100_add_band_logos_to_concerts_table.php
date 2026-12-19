<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('concerts', 'band_logos')) {
            return;
        }

        Schema::table('concerts', function (Blueprint $table) {
            $table->json('band_logos')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('concerts', 'band_logos')) {
            Schema::table('concerts', fn (Blueprint $table) => $table->dropColumn('band_logos'));
        }
    }
};
