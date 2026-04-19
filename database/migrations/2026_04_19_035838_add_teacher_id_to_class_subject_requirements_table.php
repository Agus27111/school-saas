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
        Schema::table('class_subject_requirements', function (Blueprint $row) {
            $row->foreignId('teacher_id')->nullable()->after('subject_id')->constrained('teachers')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('class_subject_requirements', function (Blueprint $row) {
            $row->dropForeign(['teacher_id']);
            $row->dropColumn('teacher_id');
        });
    }
};
