<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $kamar_tersedia = DB::table('kamar')->where('status', 'tersedia')->count();
        $total_penghuni = DB::table('penghuni')->where('status', 'aktif')->count();
        $pendapatan = DB::table('pembayaran')->where('status', 'lunas')->sum('tagihan_sewa');

        $pesanan = DB::table('pemesanan as p')
            ->join('users as u', 'p.id_user', '=', 'u.id_user')
            ->join('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
            ->where('p.status_pemesanan', 'menunggu')
            ->orderByDesc('p.created_at')
            ->limit(5)
            ->select('p.id_pemesanan', 'u.nama_lengkap', 'k.kode_kamar')
            ->get();

        // Ambil lebih dari 5 agar modal tetap bisa dibuka untuk daftar terbaru.
        $survei = DB::table('jadwal_survei as s')
            ->join('users as u', 's.id_user', '=', 'u.id_user')
            ->where('s.status', 'pending')
            ->orderByDesc('s.created_at')
            ->limit(20)
            ->select('s.*', 'u.nama_lengkap', 'u.no_hp')
            ->get();

        $tahun_berjalan = date('Y');
        $pendapatan_per_bulan = DB::table('pembayaran')
            ->select(DB::raw('MONTH(tanggal_bayar) as bulan'), DB::raw('SUM(tagihan_sewa + tagihan_wifi) as total'))
            ->where('status', 'lunas')
            ->whereYear('tanggal_bayar', $tahun_berjalan)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $chart_data = array_fill(1, 12, 0);
        foreach ($pendapatan_per_bulan as $item) {
            $chart_data[(int) $item->bulan] = (int) $item->total;
        }

        return view('admin.dashboard', compact(
            'kamar_tersedia',
            'total_penghuni',
            'pendapatan',
            'pesanan',
            'survei',
            'chart_data',
            'tahun_berjalan'
        ));
    }

    public function surveiIndex(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $survei = DB::table('jadwal_survei as s')
            ->join('users as u', 's.id_user', '=', 'u.id_user')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('u.nama_lengkap', 'like', '%' . $q . '%')
                        ->orWhere('u.no_hp', 'like', '%' . $q . '%');
                });
            })
            ->when(in_array($status, ['pending', 'selesai', 'batal'], true), function ($query) use ($status) {
                $query->where('s.status', $status);
            })
            ->orderByDesc('s.created_at')
            ->select('s.*', 'u.nama_lengkap', 'u.no_hp')
            ->paginate(15)
            ->withQueryString();

        return view('admin.survei', compact('survei', 'q', 'status'));
    }

    public function selesaiSurvei($id)
    {
        $updated = DB::table('jadwal_survei')
            ->where('id_jadwal_survei', (int) $id)
            ->where('status', 'pending')
            ->update(['status' => 'selesai', 'updated_at' => now()]);

        if (!$updated) {
            return back()->with('error', 'Jadwal survei tidak ditemukan atau sudah diproses.');
        }

        return back()->with('success', 'Jadwal survei berhasil ditandai selesai.');
    }
}
