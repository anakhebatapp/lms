<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->integer('max_attempts')->nullable()->after('randomize_answers')->comment('Null means unlimited');
            $table->boolean('show_score')->default(true)->after('max_attempts')->comment('If false, show only Pass/Fail');
            $table->enum('grading_method', ['highest', 'average', 'last'])->default('highest')->after('show_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            //
        });
    }
};
