<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('facebook_id', 'github_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unique('google_id');
            $table->unique('github_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['github_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('github_id', 'facebook_id');
        });
    }
};