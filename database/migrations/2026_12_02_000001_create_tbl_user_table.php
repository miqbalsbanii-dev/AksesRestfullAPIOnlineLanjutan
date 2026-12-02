<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_user', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('tanggal_lahir', 50);
            $table->string('jenis_kelamin', 20);
            $table->string('nomor_hp', 25);
            $table->text('alamat');
            $table->string('email', 120)->unique();
            $table->string('password', 255);
            $table->string('gambar', 255)->default('default_user.png');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_user');
    }
};
