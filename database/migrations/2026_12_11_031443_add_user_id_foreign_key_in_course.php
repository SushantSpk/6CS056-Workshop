<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Add the owner of the course to the courses table
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {

            // User who created the course
            // (nullable so the course API, which has no login, still works)
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }

    // Remove the owner column if migration is rolled back
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
