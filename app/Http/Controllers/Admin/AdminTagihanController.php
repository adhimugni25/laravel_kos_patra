<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TagihanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTagihanController extends Controller
{
    public function index(Request $request)
    {
        $service = app(TagihanService::class);

        // Pastikan penghuni aktif punya tagihan berjalan walau belum membuka aplikasi.
        DB::table('penghuni')
            ->where('status', 'aktif')
            ->orderBy('id_penghuni')
            ->chunkById(100, function ($rows) use ($service) {
                foreach ($rows as $penghuni) {
                    $service->pastikanTagihanBerikutnya($penghuni);
                }
            }, 'id_penghuni');

        $q      = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $bulan  = (string) $request->query('bulan', '');
        $tahun  = (string) $request->query('tahun', '');

        $hariIni    = $service->sekarang()->toDateString();
        $tujuhHari  = $service->sekarang()->copy()->addDays(7)->toDateString();

        $data_tagihan = DB::table('pembayaran as b')
            ->leftJoin('penghuni as ph', 'b.id_penghuni', '=', 'ph.id_penghuni')
            ->leftJoin('pemesanan as p', 'b.id_pemesanan', '=', 'p.id_pemesanan')
            ->leftJoin('users as u', function ($join) {
                $join->on('u.id_user', '=', DB::raw('COALESCE(ph.id_user, p.id_user)'));
            })
            ->leftJoin('kamar as k', function ($join) {
                $join->on('k.id_kamar', '=', DB::raw('COALESCE(ph.id_kamar, p.id_kamar)'));
            })
            ->where('b.status', 'belum_lunas')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('u.nama_lengkap', 'like', '%' . $q . '%')
                        ->orWhere('u.no_hp', 'like', '%' . $q . '%')
                        ->orWhere('k.kode_kamar', 'like', '%' . $q . '%');
                });
            })
            ->when($bulan !== '' && (int) $bulan >= 1 && (int) $bulan <= 12, function ($query) use ($bulan) {
                $query->where('b.periode_bulan', (int) $bulan);
            })
            ->when($tahun !== '' && (int) $tahun > 2000, function ($query) use ($tahun) {
                $query->where('b.periode_tahun', (int) $tahun);
            })
            ->when($status === 'terlambat', function ($query) use ($hariIni) {
                $query->whereNull('b.bukti_bayar')->whereDate('b.tanggal_jatuh_tempo', '<', $hariIni);
            })
            ->when($status === 'jatuh_tempo', function ($query) use ($hariIni) {
                $query->whereNull('b.bukti_bayar')->whereDate('b.tanggal_jatuh_tempo', '=', $hariIni);
            })
            ->when($status === 'mendekati', function ($query) use ($hariIni, $tujuhHari) {
                $query->whereNull('b.bukti_bayar')
                    ->whereDate('b.tanggal_jatuh_tempo', '>', $hariIni)
                    ->whereDate('b.tanggal_jatuh_tempo', '<=', $tujuhHari);
            })
            ->when($status === 'akan_datang', function ($query) use ($tujuhHari) {
                $query->whereNull('b.bukti_bayar')
                    ->whereDate('b.tanggal_jatuh_tempo', '>', $tujuhHari);
            })
            ->when($status === 'menunggu', function ($query) {
                $query->whereNotNull('b.bukti_bayar');
            })
            ->select('b.*', 'u.nama_lengkap', 'u.no_hp', 'k.kode_kamar')
            ->orderBy('b.tanggal_jatuh_tempo')
            ->paginate(15)
            ->withQueryString();

        $data_tagihan->getCollection()->transform(function ($row) use ($service) {
            $status = $service->statusTagihan($row);
            $row->status_key   = $status['key'];
            $row->status_label = $status['label'];
            $row->sisa_hari    = $status['sisa_hari'];

            return $row;
        });

        $dasar = DB::table('pembayaran')->where('status', 'belum_lunas');

        $jumlah_terlambat = (clone $dasar)
            ->whereNull('bukti_bayar')
            ->whereDate('tanggal_jatuh_tempo', '<', $hariIni)
            ->count();

        $total_tunggakan = (float) (clone $dasar)
            ->whereNull('bukti_bayar')
            ->whereDate('tanggal_jatuh_tempo', '<', $hariIni)
            ->sum('total_tagihan');

        $jatuh_tempo_7 = (clone $dasar)
            ->whereNull('bukti_bayar')
            ->whereDate('tanggal_jatuh_tempo', '>=', $hariIni)
            ->whereDate('tanggal_jatuh_tempo', '<=', $tujuhHari)
            ->count();

        $tahun_list = DB::table('pembayaran')
            ->select('periode_tahun')
            ->distinct()
            ->orderByDesc('periode_tahun')
            ->pluck('periode_tahun');

        return view('admin.tagihan', compact(
            'data_tagihan', 'jumlah_terlambat', 'total_tunggakan', 'jatuh_tempo_7',
            'tahun_list', 'q', 'status', 'bulan', 'tahun'
        ));
    }
}
