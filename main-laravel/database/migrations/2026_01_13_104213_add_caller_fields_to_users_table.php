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
        Schema::table('users', function (Blueprint $table) {
            $table->string('dsp', 10)->default('hunt')->after('email');
            $table->tinyInteger('caller_active')->default(0)->after('password');
            $table->string('login_with', 20)->default('main')->after('caller_active');
            $table->string('social_auth_id', 1024)->nullable()->after('login_with');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['dsp', 'caller_active', 'login_with', 'social_auth_id']);
        });
    }
};
