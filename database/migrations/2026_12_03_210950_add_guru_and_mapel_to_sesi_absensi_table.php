<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sesi_absensi', function (Blueprint $table) {

            $table->foreignId('guru_id')
                ->nullable()
                ->after('admin_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('mata_pelajaran_id')
                ->nullable()
                ->after('guru_id')
                ->constrained('mata_pelajarans')
                ->cascadeOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('sesi_absensi', function (Blueprint $table) {

            $table->dropForeign(['guru_id']);
            $table->dropForeign(['mata_pelajaran_id']);

            $table->dropColumn([
                'guru_id',
                'mata_pelajaran_id',
            ]);

        });
    }
};
