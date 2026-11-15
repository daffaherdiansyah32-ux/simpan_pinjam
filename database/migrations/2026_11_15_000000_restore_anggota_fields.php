<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'nomor_anggota' => ! Schema::hasColumn('anggotas', 'nomor_anggota'),
            'nama' => ! Schema::hasColumn('anggotas', 'nama'),
            'alamat' => ! Schema::hasColumn('anggotas', 'alamat'),
            'telepon' => ! Schema::hasColumn('anggotas', 'telepon'),
        ];

        if (! in_array(true, $columns, true)) {
            return;
        }

        if (DB::table('anggotas')->exists()) {
            throw new RuntimeException(
                'Cannot restore anggota fields while records exist. Back up or migrate the existing data first.'
            );
        }

        Schema::table('anggotas', function (Blueprint $table) use ($columns) {
            if ($columns['nomor_anggota']) {
                $table->string('nomor_anggota')->unique();
            }

            if ($columns['nama']) {
                $table->string('nama');
            }

            if ($columns['alamat']) {
                $table->text('alamat');
            }

            if ($columns['telepon']) {
                $table->string('telepon');
            }
        });
    }

    public function down(): void
    {
        // These fields belong to the original table schema and are unsafe to drop here.
    }
};
