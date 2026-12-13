<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TagihanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminPaymentController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $bulan  = (string) $request->query('bulan', '');
        $tahun  = (string) $request->query('tahun', '');

        $data_bayar = $this->baseQuery()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('u.nama_lengkap', 'like', '%' . $q . '%')
                        ->orWhere('k.kode_kamar', 'like', '%' . $q . '%')
                        ->orWhere('b.no_kuitansi', 'like', '%' . $q . '%');
                });
            })
            ->when(in_array($status, ['lunas', 'belum_lunas'], true), function ($query) use ($status) {
                $query->where('b.status', $status);
            })
            ->when($bulan !== '' && (int) $bulan >= 1 && (int) $bulan <= 12, function ($query) use ($bulan) {
                $query->where('b.periode_bulan', (int) $bulan);
            })
            ->when($tahun !== '' && (int) $tahun > 2000, function ($query) use ($tahun) {
                $query->where('b.periode_tahun', (int) $tahun);
            })
            ->orderByDesc('b.created_at')
            ->paginate(15)
            ->withQueryString();

        $total_pendapatan  = (float) DB::table('pembayaran')->where('status', 'lunas')->sum('total_tagihan');
        $lunas_count       = DB::table('pembayaran')->where('status', 'lunas')->count();
        $belum_lunas_count = DB::table('pembayaran')->where('status', 'belum_lunas')->count();

        $tahun_list = DB::table('pembayaran')
            ->select('periode_tahun')
            ->distinct()
            ->orderByDesc('periode_tahun')
            ->pluck('periode_tahun');

        return view('admin.pembayaran', compact(
            'data_bayar', 'total_pendapatan', 'lunas_count', 'belum_lunas_count',
            'tahun_list', 'q', 'status', 'bulan', 'tahun'
        ));
    }

    public function markLunas($id)
    {
        $pembayaran = DB::table('pembayaran')->where('id_pembayaran', (int) $id)->first();

        if (!$pembayaran) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        if ($pembayaran->status === 'lunas') {
            return back()->with('success', 'Pembayaran ini sudah berstatus lunas.');
        }

        $noKuitansi = $pembayaran->no_kuitansi ?: ('KP-' . now()->format('Ymd') . '-' . $pembayaran->id_pembayaran);
        $metode     = $pembayaran->metode_bayar ?: (!empty($pembayaran->bukti_bayar) ? 'transfer' : 'tunai');

        DB::table('pembayaran')->where('id_pembayaran', $pembayaran->id_pembayaran)->update([
            'status'           => 'lunas',
            'jumlah_bayar'     => $pembayaran->total_tagihan,
            'tanggal_bayar'    => now()->toDateString(),
            'metode_bayar'     => $metode,
            'no_kuitansi'      => $noKuitansi,
            'qr_token'         => $pembayaran->qr_token ?: Str::random(32),
            'tanggal_terbit'   => $pembayaran->tanggal_terbit ?: now()->toDateString(),
            'diterbitkan_oleh' => Auth::id(),
        ]);

        $penghuni = !empty($pembayaran->id_penghuni)
            ? DB::table('penghuni')->where('id_penghuni', $pembayaran->id_penghuni)->first()
            : null;

        if ($penghuni) {
            app(TagihanService::class)->pastikanTagihanBerikutnya($penghuni);
        }

        return back()->with('success', 'Pembayaran berhasil ditandai lunas dan kuitansi telah diterbitkan.');
    }

    public function scanForm()
    {
        return view('admin.scan_qr', ['hasil' => null, 'token' => '', 'scanError' => null]);
    }

    public function scan(Request $request)
    {
        $request->validate([
            'token' => 'required|string|max:500',
        ], [
            'token.required' => 'Masukkan kode atau tempel URL kuitansi terlebih dahulu.',
        ]);

        $raw   = trim($request->input('token'));
        $token = $raw;

        // QR berisi URL kuitansi, ambil bagian token terakhirnya.
        if (str_contains($raw, '/')) {
            $path  = parse_url($raw, PHP_URL_PATH) ?: $raw;
            $token = basename(rtrim($path, '/'));
        }

        $hasil = $this->baseQuery()
            ->where(function ($query) use ($raw, $token) {
                $query->where('b.qr_token', $token)
                    ->orWhere('b.qr_token', $raw)
                    ->orWhere('b.no_kuitansi', $token)
                    ->orWhere('b.no_kuitansi', $raw);
            })
            ->first();

        if (!$hasil) {
            return view('admin.scan_qr', [
                'hasil'     => null,
                'token'     => $raw,
                'scanError' => 'Data pembayaran tidak ditemukan. Periksa kembali kode QR atau nomor kuitansi.',
            ]);
        }

        return view('admin.scan_qr', ['hasil' => $hasil, 'token' => $raw, 'scanError' => null]);
    }

    private function baseQuery()
    {
        return DB::table('pembayaran as b')
            ->leftJoin('pemesanan as p', 'b.id_pemesanan', '=', 'p.id_pemesanan')
            ->leftJoin('penghuni as ph', 'b.id_penghuni', '=', 'ph.id_penghuni')
            ->leftJoin('users as u', function ($join) {
                $join->on('u.id_user', '=', DB::raw('COALESCE(ph.id_user, p.id_user)'));
            })
            ->leftJoin('kamar as k', function ($join) {
                $join->on('k.id_kamar', '=', DB::raw('COALESCE(ph.id_kamar, p.id_kamar)'));
            })
            ->select('b.*', 'u.nama_lengkap', 'u.no_hp', 'k.kode_kamar');
    }
}
