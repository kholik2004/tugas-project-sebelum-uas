<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_perusahaan')->default('Kholik Rent Car');
            $table->string('tagline')->default('Self Driver & With Driver');
            $table->longText('tentang')->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon', 40)->nullable();
            $table->string('email')->nullable();
            $table->string('logo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
