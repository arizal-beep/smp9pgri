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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
         $table->string('foto')->nullable();     
            $table->string('alamat')->nullable();   // alamat user
            $table->string('no_hp', 15)->nullable(); // no HP
            $table->enum('role', ['admin', 'guru', 'murid'])->default('murid');
            $table->unsignedBigInteger('kelas_id')->nullable(); // khusus murid

            $table->rememberToken();
            $table->timestamps();

            // relasi ke tabel kelas
            $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
