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
        Schema::create('tryout_user_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tryout_user_tryout_id')->constrained('tryout_user_tryouts')->onDelete('cascade');
            $table->foreignId('tryout_question_id')->constrained('tryout_questions')->onDelete('cascade');
            $table->foreignId('tryout_question_option_id')->nullable()->constrained('tryout_question_options')->onDelete('set null');
            $table->text('answer_text')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->integer('points_earned')->nullable();
            $table->timestamp('answered_at');
            $table->timestamps();
            
            // Index untuk pencarian
            $table->index(
                ['tryout_user_tryout_id', 'tryout_question_id'],
                'tua_user_tryout_question_idx'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tryout_user_answers');
    }
};