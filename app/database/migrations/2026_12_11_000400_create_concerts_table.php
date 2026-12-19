<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('concerts', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->time('time')->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('venue');
            $table->string('city', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('tickets_url', 500)->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_published', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('concerts');
    }
};
