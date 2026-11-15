<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('anggotas', 'user_id')) {
            return;
        }

        if (DB::table('anggotas')->exists()) {
            throw new RuntimeException(
                'Cannot add anggotas.user_id while anggota records exist. Assign each existing anggota to a user first.'
            );
        }

        Schema::table('anggotas', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('anggotas', 'user_id')) {
            return;
        }

        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
