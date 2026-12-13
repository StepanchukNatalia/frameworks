<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('excursions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->dateTime('date');
            $table->decimal('price', 10, 2);
            $table->foreignId('route_id')->constrained('routes');
            $table->foreignId('guide_id')->constrained('guides');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('excursions');
    }
};