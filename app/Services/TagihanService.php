<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TagihanService
{
    public const ZONA_WAKTU = 'Asia/Jakarta';

    /**
     * Waktu sekarang pada zona waktu billing (tanpa mengubah timezone global).
     */
    public function sekarang(): Carbon
    {
        return now()->timezone(self::ZONA_WAKTU);
    }

    public function biayaWifi(): float
    {
        return (float) (DB::table('fasilitas')
            ->where('nama_fasilitas', 'WiFi')
            ->value('biaya_tambahan') ?? 0);
    }

    /**
     * Tanggal jatuh tempo sebuah periode: hari tanggal masuk, dibatasi jumlah
     * hari pada bulan tersebut.
     */
    public function tanggalJatuhTempo(object $penghuni, int $bulan, int $tahun): Carbon
    {
        $masuk = Carbon::parse($penghuni->tanggal_masuk, self::ZONA_WAKTU);
        $jumlahHari = Carbon::createFromDate($tahun, $bulan, 1, self::ZONA_WAKTU)->daysInMonth;

        return Carbon::createFromDate(
            $tahun,
            $bulan,
            min((int) $masuk->day, $jumlahHari),
            self::ZONA_WAKTU
        )->startOfDay();
    }

    /**
     * Buat tagihan periode berikutnya bila memungkinkan.
     * Mengembalikan id_pembayaran baru, atau null bila tidak ada yang dibuat.
     */
    public function pastikanTagihanBerikutnya(object $penghuni): ?int
    {
        if (isset($penghuni->status) && $penghuni->status !== 'aktif') {
            return null;
        }

        if (empty($penghuni->tanggal_keluar)) {
            return null;
        }

        $sudahAdaBelumLunas = DB::table('pembayaran')
            ->where('id_penghuni', $penghuni->id_penghuni)
            ->where('status', 'belum_lunas')
            ->exists();

        if ($sudahAdaBelumLunas) {
            return null;
        }

        $terakhir = DB::table('pembayaran')
            ->where('id_penghuni', $penghuni->id_penghuni)
            ->orderByDesc('periode_tahun')
            ->orderByDesc('periode_bulan')
            ->first();

        if ($terakhir) {
            $kursor = Carbon::createFromDate(
                (int) $terakhir->periode_tahun,
                (int) $terakhir->periode_bulan,
                1,
                self::ZONA_WAKTU
            )->addMonth();
            $bulan = (int) $kursor->month;
            $tahun = (int) $kursor->year;
        } else {
            $masuk = Carbon::parse($penghuni->tanggal_masuk, self::ZONA_WAKTU);
            $bulan = (int) $masuk->month;
            $tahun = (int) $masuk->year;
        }

        $jatuhTempo = $this->tanggalJatuhTempo($penghuni, $bulan, $tahun);
        $keluar = Carbon::parse($penghuni->tanggal_keluar, self::ZONA_WAKTU)->startOfDay();

        if ($jatuhTempo->gte($keluar)) {
            return null;
        }

        $sudahAdaPeriode = DB::table('pembayaran')
            ->where('id_penghuni', $penghuni->id_penghuni)
            ->where('periode_bulan', $bulan)
            ->where('periode_tahun', $tahun)
            ->exists();

        if ($sudahAdaPeriode) {
            return null;
        }

        $kamar = DB::table('kamar')->where('id_kamar', $penghuni->id_kamar)->first();

        if (!$kamar) {
            return null;
        }

        $sewa = (float) $kamar->harga_sewa;
        $wifi = !empty($penghuni->pakai_wifi) ? $this->biayaWifi() : 0.0;

        return DB::table('pembayaran')->insertGetId([
            'id_penghuni'         => $penghuni->id_penghuni,
            'id_pemesanan'        => $penghuni->id_pemesanan ?? null,
            'periode_bulan'       => $bulan,
            'periode_tahun'       => $tahun,
            'tagihan_sewa'        => $sewa,
            'tagihan_wifi'        => $wifi,
            'total_tagihan'       => $sewa + $wifi,
            'status'              => 'belum_lunas',
            'tanggal_jatuh_tempo' => $jatuhTempo->toDateString(),
            'created_at'          => now(),
        ]);
    }

    /**
     * Daftar seluruh periode sewa untuk ditampilkan, termasuk yang terkunci.
     */
    public function jadwalTagihan(object $penghuni): array
    {
        $rows = DB::table('pembayaran')
            ->where('id_penghuni', $penghuni->id_penghuni)
            ->orderBy('periode_tahun')
            ->orderBy('periode_bulan')
            ->get();

        $perPembayaran = [];
        foreach ($rows as $row) {
            $perPembayaran[(int) $row->periode_tahun . '-' . (int) $row->periode_bulan] = $row;
        }

        $kamar = DB::table('kamar')->where('id_kamar', $penghuni->id_kamar)->first();
        $sewa = (float) ($kamar->harga_sewa ?? 0);
        $wifiDefault = !empty($penghuni->pakai_wifi) ? $this->biayaWifi() : 0.0;

        $masuk = Carbon::parse($penghuni->tanggal_masuk, self::ZONA_WAKTU)->startOfMonth();
        $keluar = !empty($penghuni->tanggal_keluar)
            ? Carbon::parse($penghuni->tanggal_keluar, self::ZONA_WAKTU)->startOfDay()
            : null;

        $periode = [];

        if ($keluar) {
            $kursor = $masuk->copy();

            while (count($periode) < 120) {
                $bulan = (int) $kursor->month;
                $tahun = (int) $kursor->year;
                $jatuhTempo = $this->tanggalJatuhTempo($penghuni, $bulan, $tahun);

                if ($jatuhTempo->gte($keluar)) {
                    break;
                }

                $periode[$tahun . '-' . $bulan] = ['bulan' => $bulan, 'tahun' => $tahun];
                $kursor->addMonth()->startOfMonth();
            }
        }

        // Periode yang sudah punya tagihan tetap ditampilkan (termasuk data lama).
        foreach ($rows as $row) {
            $bulan = (int) $row->periode_bulan;
            $tahun = (int) $row->periode_tahun;
            $periode[$tahun . '-' . $bulan] = ['bulan' => $bulan, 'tahun' => $tahun];
        }

        if (empty($periode)) {
            $periode[(int) $masuk->year . '-' . (int) $masuk->month] = [
                'bulan' => (int) $masuk->month,
                'tahun' => (int) $masuk->year,
            ];
        }

        ksort($periode);

        $hasil = [];

        foreach ($periode as $key => $p) {
            if (isset($perPembayaran[$key])) {
                $row = $perPembayaran[$key];
                $status = $this->statusTagihan($row);

                $hasil[] = [
                    'id_pembayaran'       => (int) $row->id_pembayaran,
                    'periode_bulan'       => (int) $row->periode_bulan,
                    'periode_tahun'       => (int) $row->periode_tahun,
                    'tanggal_jatuh_tempo' => $row->tanggal_jatuh_tempo,
                    'total_tagihan'       => (float) $row->total_tagihan,
                    'tagihan_sewa'        => (float) $row->tagihan_sewa,
                    'tagihan_wifi'        => (float) $row->tagihan_wifi,
                    'status_key'          => $status['key'],
                    'status_label'        => $status['label'],
                    'sisa_hari'           => $status['sisa_hari'],
                    'countdown_ts'        => $status['countdown_ts'],
                    'terkunci'            => false,
                    'bisa_bayar'          => false,
                    'bukti_bayar'         => $row->bukti_bayar,
                    'no_kuitansi'         => $row->no_kuitansi,
                    'qr_token'            => $row->qr_token,
                ];

                continue;
            }

            $jatuhTempo = $this->tanggalJatuhTempo($penghuni, $p['bulan'], $p['tahun']);

            $hasil[] = [
                'id_pembayaran'       => null,
                'periode_bulan'       => $p['bulan'],
                'periode_tahun'       => $p['tahun'],
                'tanggal_jatuh_tempo' => $jatuhTempo->toDateString(),
                'total_tagihan'       => $sewa + $wifiDefault,
                'tagihan_sewa'        => $sewa,
                'tagihan_wifi'        => $wifiDefault,
                'status_key'          => 'terkunci',
                'status_label'        => 'Terkunci',
                'sisa_hari'           => null,
                'countdown_ts'        => $jatuhTempo->copy()->endOfDay()->getTimestamp(),
                'terkunci'            => true,
                'bisa_bayar'          => false,
                'bukti_bayar'         => null,
                'no_kuitansi'         => null,
                'qr_token'            => null,
            ];
        }

        // Hanya tagihan belum lunas paling awal yang boleh dibayar.
        $pembayaranDibuka = false;

        foreach ($hasil as &$baris) {
            if ($baris['terkunci'] || $baris['status_key'] === 'lunas') {
                continue;
            }

            if (!$pembayaranDibuka) {
                $baris['bisa_bayar'] = in_array(
                    $baris['status_key'],
                    ['terlambat', 'jatuh_tempo', 'mendekati', 'akan_datang'],
                    true
                );
                $pembayaranDibuka = true;
            }
        }

        unset($baris);

        return $hasil;
    }

    /**
     * Status tampilan turunan untuk satu baris pembayaran.
     */
    public function statusTagihan(object $pembayaran): array
    {
        $sekarang = $this->sekarang();
        $jatuhTempo = $this->tanggalJatuhTempoPembayaran($pembayaran);
        $akhirHari = $jatuhTempo->copy()->endOfDay();
        $timestamp = $akhirHari->getTimestamp();

        if (($pembayaran->status ?? '') === 'lunas') {
            return [
                'key'          => 'lunas',
                'label'        => 'Lunas',
                'sisa_hari'    => 0,
                'countdown_ts' => $timestamp,
            ];
        }

        if (!empty($pembayaran->bukti_bayar)) {
            return [
                'key'          => 'menunggu',
                'label'        => 'Menunggu verifikasi',
                'sisa_hari'    => 0,
                'countdown_ts' => $timestamp,
            ];
        }

        if ($sekarang->gt($akhirHari)) {
            $hari = (int) $jatuhTempo->copy()->startOfDay()
                ->diffInDays($sekarang->copy()->startOfDay());

            return [
                'key'          => 'terlambat',
                'label'        => 'Terlambat ' . $hari . ' hari',
                'sisa_hari'    => -$hari,
                'countdown_ts' => $timestamp,
            ];
        }

        if ($sekarang->isSameDay($jatuhTempo)) {
            return [
                'key'          => 'jatuh_tempo',
                'label'        => 'Jatuh tempo hari ini',
                'sisa_hari'    => 0,
                'countdown_ts' => $timestamp,
            ];
        }

        $hari = (int) $sekarang->copy()->startOfDay()
            ->diffInDays($jatuhTempo->copy()->startOfDay());

        if ($hari <= 7) {
            return [
                'key'          => 'mendekati',
                'label'        => 'Mendekati jatuh tempo (' . $hari . ' hari lagi)',
                'sisa_hari'    => $hari,
                'countdown_ts' => $timestamp,
            ];
        }

        return [
            'key'          => 'akan_datang',
            'label'        => 'Akan datang (' . $hari . ' hari lagi)',
            'sisa_hari'    => $hari,
            'countdown_ts' => $timestamp,
        ];
    }

    /**
     * Hitung ulang jatuh tempo tagihan yang belum lunas setelah tanggal masuk berubah.
     */
    public function perbaruiJatuhTempo(object $penghuni): void
    {
        $rows = DB::table('pembayaran')
            ->where('id_penghuni', $penghuni->id_penghuni)
            ->where('status', 'belum_lunas')
            ->get();

        foreach ($rows as $row) {
            $jatuhTempo = $this->tanggalJatuhTempo(
                $penghuni,
                (int) $row->periode_bulan,
                (int) $row->periode_tahun
            );

            DB::table('pembayaran')
                ->where('id_pembayaran', $row->id_pembayaran)
                ->update(['tanggal_jatuh_tempo' => $jatuhTempo->toDateString()]);
        }
    }

    private function tanggalJatuhTempoPembayaran(object $pembayaran): Carbon
    {
        if (!empty($pembayaran->tanggal_jatuh_tempo)) {
            return Carbon::parse($pembayaran->tanggal_jatuh_tempo, self::ZONA_WAKTU)->startOfDay();
        }

        return Carbon::createFromDate(
            (int) $pembayaran->periode_tahun,
            (int) $pembayaran->periode_bulan,
            1,
            self::ZONA_WAKTU
        )->startOfDay();
    }
}
