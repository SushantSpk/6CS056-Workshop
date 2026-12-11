<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Add the role column to the users table
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Role of the user, every new user is a normal user
            $table->enum('role', ['user', 'admin'])->default('user');
        });
    }

    // Remove the role column if migration is rolled back
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
