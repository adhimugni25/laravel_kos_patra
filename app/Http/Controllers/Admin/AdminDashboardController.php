<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Query Statistik
        $kamar_tersedia = DB::table('kamar')->where('status', 'tersedia')->count();
        $total_penghuni = DB::table('penghuni')->where('status', 'aktif')->count();
        $pendapatan = DB::table('pembayaran')->where('status', 'lunas')->sum('tagihan_sewa');

        // 2. Query List Pesanan Terbaru (menunggu)
        $pesanan = DB::table('pemesanan as p')
            ->join('users as u', 'p.id_user', '=', 'u.id_user')
            ->join('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
            ->where('p.status_pemesanan', 'menunggu')
            ->orderBy('p.created_at', 'desc')
            ->limit(5)
            ->select('p.id_pemesanan', 'u.nama_lengkap', 'k.kode_kamar')
            ->get();

        // 3. Query List Survei Pending
        $survei = DB::table('survei')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 4. Data untuk Grafik Pendapatan per Bulan (Tahun Berjalan)
        $tahun_berjalan = date('Y');
        $pendapatan_per_bulan = DB::table('pembayaran')
            ->select(DB::raw('MONTH(tanggal_bayar) as bulan'), DB::raw('SUM(tagihan_sewa + tagihan_wifi) as total'))
            ->where('status', 'lunas')
            ->whereYear('tanggal_bayar', $tahun_berjalan)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Siapkan array dengan 12 bulan (default 0)
        $chart_data = array_fill(1, 12, 0);
        foreach ($pendapatan_per_bulan as $item) {
            $chart_data[$item->bulan] = (int)$item->total;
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
}
