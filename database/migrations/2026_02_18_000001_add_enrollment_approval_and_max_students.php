<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add enrollment approval fields to kelas_students pivot table
        Schema::table('kelas_students', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved')->after('enrolled_at');
            $table->timestamp('approved_at')->nullable()->after('status');
        });

        // Add max_students to kelas table
        Schema::table('kelas', function (Blueprint $table) {
            $table->unsignedInteger('max_students')->nullable()->after('semester');
        });
    }

    public function down(): void
    {
        Schema::table('kelas_students', function (Blueprint $table) {
            $table->dropColumn(['status', 'approved_at']);
        });

        Schema::table('kelas', function (Blueprint $table) {
            $table->dropColumn('max_students');
        });
    }
};
