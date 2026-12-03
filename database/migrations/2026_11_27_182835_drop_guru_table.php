<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('guru');
    }

    public function down(): void
    {
        // Tidak mengembalikan tabel guru.
    }
};