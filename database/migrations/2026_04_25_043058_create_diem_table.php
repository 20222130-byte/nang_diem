<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diem', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sinh_vien_id')
                  ->constrained('sinhvien')
                  ->onDelete('cascade');

            $table->float('diem_chuyen_can');
            $table->float('diem_giua_ky');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diem');
    }
};