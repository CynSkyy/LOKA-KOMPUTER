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
    Schema::create('bonus', function (Blueprint $table) {
        $table->id();
        $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
        $table->string('periode', 7);
        $table->unsignedInteger('kehadiran')->default(0);
        $table->unsignedInteger('keterlambatan')->default(0);
        $table->unsignedInteger('lembur')->default(0);
        $table->unsignedTinyInteger('sikap')->default(2);
        $table->decimal('utilitas_kehadiran', 6, 2)->default(0);
        $table->decimal('utilitas_keterlambatan', 6, 2)->default(0);
        $table->decimal('utilitas_lembur', 6, 2)->default(0);
        $table->decimal('utilitas_sikap', 6, 2)->default(0);
        $table->decimal('skor_kehadiran', 6, 2)->default(0);
        $table->decimal('skor_keterlambatan', 6, 2)->default(0);
        $table->decimal('skor_lembur', 6, 2)->default(0);
        $table->decimal('skor_sikap', 6, 2)->default(0);
        $table->decimal('nilai_akhir', 6, 2)->default(0);
        $table->unsignedInteger('peringkat')->default(0);
        $table->unsignedBigInteger('nominal_bonus')->default(0);
        $table->timestamps();

        $table->unique(['karyawan_id', 'periode']);
    });
}

public function down(): void
{
    Schema::dropIfExists('bonus');
}
};
