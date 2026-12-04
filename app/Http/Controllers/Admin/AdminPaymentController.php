<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $data_bayar = DB::table('pembayaran as b')
            ->leftJoin('pemesanan as p', 'b.id_pemesanan', '=', 'p.id_pemesanan')
            ->leftJoin('users as u', 'p.id_user', '=', 'u.id_user')
            ->leftJoin('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
            ->select('b.*', 'u.nama_lengkap', 'k.kode_kamar')
            ->orderByDesc('b.created_at')
            ->get();

        $total_pendapatan = 0;
        $lunas_count = 0;
        $belum_lunas_count = 0;

        foreach ($data_bayar as $b) {
            if ($b->status === 'lunas') {
                $total_pendapatan += $b->total_tagihan;
                $lunas_count++;
            } else {
                $belum_lunas_count++;
            }
        }

        return view('admin.pembayaran', compact(
            'data_bayar', 'total_pendapatan', 'lunas_count', 'belum_lunas_count'
        ));
    }
}
