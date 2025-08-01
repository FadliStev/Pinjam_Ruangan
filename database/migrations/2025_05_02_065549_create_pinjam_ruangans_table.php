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
        Schema::create('pinjam_ruangans', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('nama_ruangan')->nullable();
            $table->foreignId('user_id')->constrained('users');
            $table->string('hari')->nullable();
            $table->date('tanggal')->nullable();
            $table->string('jam')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pinjam_ruangans');
    }
};
