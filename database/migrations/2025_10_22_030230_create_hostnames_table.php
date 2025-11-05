<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hostnames', function (Blueprint $table) {
            $table->id();
            // Data membuat Hostname
            $table->string('country_code', 2)->default('ID'); // ID
            $table->string('code', 5)->unique(); // 00601 (Nomor PC/Desktop)
            $table->string('user_id'); // Nama User
            $table->char('dg_ipla_type', 1); // G atau L
            $table->string('location_code', 2); // 10 atau 20
            $table->string('department_code'); // Section
            $table->char('pc_type', 1); // D atau L
            
            // Kolom untuk menyimpan Hostname Lengkap (Hasil Gabungan)
            $table->string('full_hostname')->unique(); 

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hostnames');
    }
};