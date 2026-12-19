<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('rituals', 'cover_image')) {
            return;
        }

        Schema::table('rituals', function (Blueprint $table) {
            $table->string('cover_image')->nullable()->after('image_en');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('rituals', 'cover_image')) {
            Schema::table('rituals', fn (Blueprint $table) => $table->dropColumn('cover_image'));
        }
    }
};
