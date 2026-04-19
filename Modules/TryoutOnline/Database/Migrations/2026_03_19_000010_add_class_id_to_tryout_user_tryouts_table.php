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
        Schema::table('tryout_user_tryouts', function (Blueprint $table) {
            $table->foreignId('class_id')
                ->nullable()
                ->after('tryout_package_id')
                ->constrained('classes')
                ->nullOnDelete();

            $table->index(['tryout_package_id', 'class_id', 'status'], 'tryout_package_class_status_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tryout_user_tryouts', function (Blueprint $table) {
            $table->dropIndex('tryout_package_class_status_index');
            $table->dropConstrainedForeignId('class_id');
        });
    }
};
