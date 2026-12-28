<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('simpanan')) {
            Schema::create('simpanan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('jenis');
                $table->decimal('jumlah', 15, 2);
                $table->text('keterangan')->nullable();
                $table->date('tanggal');
                $table->timestamps();
                $table->index(['user_id', 'jenis']);
            });
        }

        if (! Schema::hasTable('pinjaman')) {
            Schema::create('pinjaman', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->decimal('jumlah_pinjaman', 15, 2);
                $table->unsignedInteger('jangka_waktu')->default(12);
                $table->decimal('angsuran_per_bulan', 15, 2)->nullable();
                $table->text('keperluan')->nullable();
                $table->string('status')->default('Menunggu Verifikasi');
                $table->date('tanggal_pengajuan')->nullable();
                $table->timestamps();
                $table->index(['user_id', 'status']);
            });
        }

        if (! Schema::hasTable('transaksi')) {
            Schema::create('transaksi', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('jenis');
                $table->decimal('jumlah', 15, 2);
                $table->text('keterangan')->nullable();
                $table->date('tanggal');
                $table->timestamps();
                $table->index(['user_id', 'jenis', 'tanggal']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('pinjaman');
        Schema::dropIfExists('simpanan');
    }
};
