<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->date('tanggal_jatuh_tempo')->nullable()->after('total_tagihan');
            $table->index(['status', 'tanggal_jatuh_tempo'], 'pembayaran_status_jatuh_tempo_index');
        });

        // Isi tanggal jatuh tempo data lama berdasarkan hari tanggal masuk.
        $rows = DB::table('pembayaran as b')
            ->leftJoin('penghuni as ph', 'b.id_penghuni', '=', 'ph.id_penghuni')
            ->leftJoin('pemesanan as p', 'b.id_pemesanan', '=', 'p.id_pemesanan')
            ->select(
                'b.id_pembayaran', 'b.periode_bulan', 'b.periode_tahun',
                'ph.tanggal_masuk', 'p.tanggal_mulai'
            )
            ->whereNull('b.tanggal_jatuh_tempo')
            ->get();

        foreach ($rows as $row) {
            $mulai = $row->tanggal_masuk ?: $row->tanggal_mulai;

            if (!$mulai) {
                continue;
            }

            $hariMasuk = Carbon::parse($mulai)->day;
            $jumlahHari = Carbon::createFromDate((int) $row->periode_tahun, (int) $row->periode_bulan, 1)->daysInMonth;
            $jatuhTempo = Carbon::createFromDate(
                (int) $row->periode_tahun,
                (int) $row->periode_bulan,
                min($hariMasuk, $jumlahHari)
            );

            DB::table('pembayaran')
                ->where('id_pembayaran', $row->id_pembayaran)
                ->update(['tanggal_jatuh_tempo' => $jatuhTempo->toDateString()]);
        }
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropIndex('pembayaran_status_jatuh_tempo_index');
            $table->dropColumn('tanggal_jatuh_tempo');
        });
    }
};
