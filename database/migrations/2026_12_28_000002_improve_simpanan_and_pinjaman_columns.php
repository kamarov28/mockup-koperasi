<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('simpanan') && ! Schema::hasColumn('simpanan', 'tipe')) {
            Schema::table('simpanan', function (Blueprint $table) {
                $table->string('tipe')->default('setor')->after('jenis');
            });

            DB::table('simpanan')
                ->whereRaw("LOWER(COALESCE(keterangan, '')) LIKE '%penarikan%'")
                ->update(['tipe' => 'tarik']);
        }

        if (Schema::hasTable('pinjaman')) {
            Schema::table('pinjaman', function (Blueprint $table) {
                if (! Schema::hasColumn('pinjaman', 'catatan_admin')) {
                    $table->text('catatan_admin')->nullable()->after('keperluan');
                }
                if (! Schema::hasColumn('pinjaman', 'disetujui_at')) {
                    $table->timestamp('disetujui_at')->nullable()->after('status');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('simpanan') && Schema::hasColumn('simpanan', 'tipe')) {
            Schema::table('simpanan', function (Blueprint $table) {
                $table->dropColumn('tipe');
            });
        }

        if (Schema::hasTable('pinjaman')) {
            Schema::table('pinjaman', function (Blueprint $table) {
                $columns = array_filter(
                    ['catatan_admin', 'disetujui_at'],
                    fn (string $col): bool => Schema::hasColumn('pinjaman', $col),
                );
                if ($columns !== []) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
