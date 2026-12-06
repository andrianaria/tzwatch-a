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
        Schema::table('google_access_tokens', function (Blueprint $table) {
            $table->string('google_account_id'); // Add the new column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('google_access_tokens', function (Blueprint $table) {
            $table->dropColumn('google_account_id'); // Rollback the column addition
        });
    }
};
