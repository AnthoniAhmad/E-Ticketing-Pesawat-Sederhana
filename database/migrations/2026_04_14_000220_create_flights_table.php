<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('airline_id')->constrained('airlines');
            $table->foreignId('origin_airport_id')->constrained('airports');
            $table->foreignId('destination_airport_id')->constrained('airports');
            $table->string('flight_number', 20); // GA-123
            $table->date('departure_date');
            $table->time('departure_time');
            $table->time('arrival_time')->nullable();
            $table->unsignedInteger('price'); // IDR
            $table->unsignedInteger('capacity');
            $table->unsignedInteger('seats_available');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['origin_airport_id', 'destination_airport_id', 'departure_date'], 'flight_search_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};

