<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rituals', function (Blueprint $table) {
            $table->id();
            $table->string('number', 12)->unique();
            $table->unsignedSmallInteger('position')->unique();
            $table->string('band');
            $table->string('album');
            $table->unsignedSmallInteger('year');
            $table->string('summary', 500)->nullable();
            $table->string('origin')->nullable();
            $table->string('released')->nullable();
            $table->string('recording')->nullable();
            $table->string('lineup', 500)->nullable();
            $table->string('cover_credit')->nullable();
            $table->text('text_es')->nullable();
            $table->text('text_en')->nullable();
            $table->string('image_es')->nullable();
            $table->string('image_en')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rituals');
    }
};
