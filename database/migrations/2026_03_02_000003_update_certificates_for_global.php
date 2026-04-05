<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            // Make kelas_id nullable for global certificates
            $table->foreignId('kelas_id')->nullable()->change();
            
            // Add type and transcript_data
            $table->enum('type', ['module', 'global'])->default('global')->after('kelas_id');
            $table->json('transcript_data')->nullable()->after('file_path');
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn(['type', 'transcript_data']);
        });
    }
};
