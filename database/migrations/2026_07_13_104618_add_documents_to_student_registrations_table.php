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
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->string('ijazah_file')->nullable()->after('status');
            $table->string('kk_file')->nullable()->after('ijazah_file');
            $table->string('akta_file')->nullable()->after('kk_file');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->dropColumn(['ijazah_file', 'kk_file', 'akta_file']);
        });
    }
};
