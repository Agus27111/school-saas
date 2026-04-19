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
        Schema::create('tryout_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tryout_package_id')->constrained('tryout_packages')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tryout_user_tryout_id')->constrained('tryout_user_tryouts')->onDelete('cascade');
            $table->integer('rank');
            $table->decimal('total_score', 8, 2);
            $table->integer('completion_time_minutes');
            $table->timestamp('completed_at');
            $table->timestamps();
            
            // Unique constraint agar 1 user hanya punya 1 ranking per paket
            $table->unique(['tryout_package_id', 'user_id'], 'unique_package_user_ranking');
            
            // Index untuk pencarian
            $table->index(['tryout_package_id', 'rank']);
            $table->index(['total_score']);
            $table->index(['completed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tryout_rankings');
    }
};