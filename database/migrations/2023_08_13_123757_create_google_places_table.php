<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('google_places', function (Blueprint $table) {
            $table->id();
            $table->string('place_id')->unique(); // Assuming place_id is the unique identifier
            $table->string('name'); // New column: Name of the place
            $table->dateTime('date_connected'); // New column: Date the place was connected
            $table->boolean('is_active')->default(true); // New column: Indicates if the place is active
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('google_places');
    }
};
