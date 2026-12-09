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
        Schema::create('ruangans', function (Blueprint $table) {
            $table->id();
            $table->enum('tier',['basic','premium','ultra'])->default('basic');
            $table->decimal('harga',12,2);
            $table->enum('status',['ditempati','tersedia'])->default('tersedia');
            $table->string('ukuran_ruangan');
            $table->string('lantai');
            $table->string('gambar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ruangans');
    }
};
