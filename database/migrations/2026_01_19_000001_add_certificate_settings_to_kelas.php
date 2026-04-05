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
        Schema::table('kelas', function (Blueprint $table) {
            // Add description if likely missing based on analysis, and new columns
            if (!Schema::hasColumn('kelas', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
            $table->string('cert_no_prefix')->nullable()->after('name');
            $table->string('cert_signature')->nullable()->after('cert_no_prefix');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropColumn(['cert_no_prefix', 'cert_signature']);
        });
    }
};
