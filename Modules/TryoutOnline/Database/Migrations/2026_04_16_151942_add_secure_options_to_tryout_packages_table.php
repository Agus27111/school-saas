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
        Schema::table('tryout_packages', function (Blueprint $table) {
            $table->string('access_code')->nullable()->after('description');
            $table->boolean('show_explanation')->default(true)->after('is_active');
            $table->boolean('is_randomized')->default(false)->after('show_explanation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tryout_packages', function (Blueprint $table) {
            $table->dropColumn(['access_code', 'show_explanation', 'is_randomized']);
        });
    }
};
