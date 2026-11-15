<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pinjamen')) {
            throw new RuntimeException('The pinjamen table must exist before its transaction fields can be added.');
        }

        $columns = ['anggota_id', 'tanggal', 'jumlah', 'status', 'keterangan'];
        $existingColumns = array_filter($columns, fn ($column) => Schema::hasColumn('pinjamen', $column));

        if (count($existingColumns) === count($columns)) {
            return;
        }

        if ($existingColumns !== [] || DB::table('pinjamen')->exists()) {
            throw new RuntimeException(
                'The pinjamen table has an unexpected schema or existing records. Resolve it before adding transaction fields.'
            );
        }

        Schema::table('pinjamen', function (Blueprint $table) {
            $table->foreignId('anggota_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->decimal('jumlah', 15, 2);
            $table->string('status')->default('Belum Lunas');
            $table->string('keterangan')->nullable();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('pinjamen', 'anggota_id')) {
            return;
        }

        Schema::table('pinjamen', function (Blueprint $table) {
            $table->dropForeign(['anggota_id']);
            $table->dropColumn(['anggota_id', 'tanggal', 'jumlah', 'status', 'keterangan']);
        });
    }
};
