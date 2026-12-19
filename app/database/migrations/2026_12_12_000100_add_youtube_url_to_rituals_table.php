<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('rituals', 'youtube_url')) {
            return;
        }

        Schema::table('rituals', function (Blueprint $table) {
            $table->string('youtube_url', 191)->nullable()->after('image_en');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('rituals', 'youtube_url')) {
            Schema::table('rituals', fn (Blueprint $table) => $table->dropColumn('youtube_url'));
        }
    }
};
