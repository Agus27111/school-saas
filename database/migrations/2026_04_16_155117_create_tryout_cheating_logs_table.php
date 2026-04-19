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
        Schema::create('tryout_cheating_logs', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('tryout_user_tryout_id')->constrained()->onDelete('cascade');
            $blueprint->string('reason');
            $blueprint->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tryout_cheating_logs');
    }
};
