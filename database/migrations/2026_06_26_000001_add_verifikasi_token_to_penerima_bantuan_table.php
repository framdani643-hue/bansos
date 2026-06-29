<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('penerima_bantuan', 'verifikasi_token')) {
            Schema::table('penerima_bantuan', function (Blueprint $table) {
                $table->string('verifikasi_token', 32)->nullable()->unique()->after('status');
            });
        }

        $rows = DB::table('penerima_bantuan')
            ->select('id')
            ->whereNull('verifikasi_token')
            ->where('status', 'disetujui')
            ->get();

        foreach ($rows as $row) {
            do {
                $token = 'PB-' . Str::upper(Str::random(10));
            } while (DB::table('penerima_bantuan')->where('verifikasi_token', $token)->exists());

            DB::table('penerima_bantuan')
                ->where('id', $row->id)
                ->update(['verifikasi_token' => $token]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('penerima_bantuan', 'verifikasi_token')) {
            Schema::table('penerima_bantuan', function (Blueprint $table) {
                $table->dropUnique(['verifikasi_token']);
                $table->dropColumn('verifikasi_token');
            });
        }
    }
};
