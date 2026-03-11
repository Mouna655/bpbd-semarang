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
        Schema::create('incidents', function (Blueprint $table) {
        $table->id();
        $table->enum('jenis_bencana', ['Banjir', 'Tanah Longsor', 'Kebakaran', 'Gempa Bumi', 'Tsunami', 'Lainnya']);
        $table->date('waktu_kejadian');
        $table->string('desa');
        $table->string('kecamatan');
        $table->integer('jumlah_korban');
        $table->enum('status', ['Darurat', 'Dalam Proses', 'Aktif', 'Selesai'])->default('Darurat');
        $table->text('deskripsi')->nullable();
        $table->decimal('latitude', 10, 7);
        $table->decimal('longitude', 10, 7);
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
