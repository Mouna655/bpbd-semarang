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
        Schema::create('victims', function (Blueprint $table) {
        $table->id();
        $table->foreignId('incident_id')->constrained()->cascadeOnDelete();
        $table->string('nama');
        $table->integer('umur');
        $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
        $table->enum('status_korban', ['Meninggal', 'Hilang', 'Luka-luka', 'Selamat']);
        $table->string('kejadian');
        $table->string('alamat')->nullable();
        $table->text('keterangan')->nullable();
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('victims');
    }
};
