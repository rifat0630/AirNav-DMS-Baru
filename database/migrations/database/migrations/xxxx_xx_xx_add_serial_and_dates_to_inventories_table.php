<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            if (!Schema::hasColumn('inventories', 'serial_number')) {
                $table->string('serial_number')->nullable()->after('nama_peralatan');
            }
            if (!Schema::hasColumn('inventories', 'tanggal_masuk')) {
                $table->date('tanggal_masuk')->nullable()->after('kondisi');
            }
            if (!Schema::hasColumn('inventories', 'tanggal_rusak')) {
                $table->date('tanggal_rusak')->nullable()->after('tanggal_masuk');
            }
            if (!Schema::hasColumn('inventories', 'tanggal_diperbaiki')) {
                $table->date('tanggal_diperbaiki')->nullable()->after('tanggal_rusak');
            }
            if (!Schema::hasColumn('inventories', 'tanggal_selesai_diperbaiki')) {
                $table->date('tanggal_selesai_diperbaiki')->nullable()->after('tanggal_diperbaiki');
            }
        });
    }

    public function down(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->dropColumn([
                'serial_number',
                'tanggal_masuk',
                'tanggal_rusak',
                'tanggal_diperbaiki',
                'tanggal_selesai_diperbaiki',
            ]);
        });
    }
};
