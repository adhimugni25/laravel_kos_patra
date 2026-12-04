<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function editProfil()
    {
        $user = (array) DB::table('users')->where('id_user', auth()->id())->first();
        return view('user.edit_profil', compact('user'));
    }

    public function jadwalSurvei()
    {
        $survei = DB::table('survei')
            ->where('id_user', auth()->id())
            ->orderBy('tanggal_survei', 'desc')
            ->get()
            ->map(function ($item) {
                return (array) $item;
            })
            ->toArray();

        return view('user.jadwal_survei', compact('survei'));
    }

    public function verifikasiIdentitas()
    {
        $message = session('message', '');
        $message_type = session('message_type', '');
        return view('user.verifikasi_identitas', compact('message', 'message_type'));
    }

    public function statusSewa()
    {
        $riwayat = DB::table('pemesanan as p')
            ->join('kamar as k', 'p.id_kamar', '=', 'k.id_kamar')
            ->join('gedung as g', 'k.id_gedung', '=', 'g.id_gedung')
            ->where('p.id_user', auth()->id())
            ->orderBy('p.created_at', 'desc')
            ->select('p.*', 'k.kode_kamar', 'g.nama_gedung')
            ->get()
            ->map(function ($item) {
                return (array) $item;
            })
            ->toArray();

        return view('user.status_sewa', compact('riwayat'));
    }

    public function tagihan()
    {
        $tagihan = DB::table('pembayaran as b')
            ->leftJoin('penghuni as ph', 'b.id_penghuni', '=', 'ph.id_penghuni')
            ->leftJoin('pemesanan as p', 'b.id_pemesanan', '=', 'p.id_pemesanan')
            ->leftJoin('kamar as k', function ($join) {
                $join->on('k.id_kamar', '=', DB::raw('COALESCE(ph.id_kamar, p.id_kamar)'));
            })
            ->where(function ($query) {
                $query->where('ph.id_user', auth()->id())->orWhere('p.id_user', auth()->id());
            })
            ->orderBy('b.created_at', 'desc')
            ->select('b.*', 'k.kode_kamar')
            ->get()
            ->map(function ($item) {
                return (array) $item;
            })
            ->toArray();

        return view('user.tagihan', compact('tagihan'));
    }

    public function verifyKuitansi($token)
    {
        $pembayaran = DB::table('pembayaran as b')
            ->leftJoin('penghuni as ph', 'b.id_penghuni', '=', 'ph.id_penghuni')
            ->leftJoin('pemesanan as p', 'b.id_pemesanan', '=', 'p.id_pemesanan')
            ->join('users as u', function ($join) {
                $join->on('u.id_user', '=', DB::raw('COALESCE(ph.id_user, p.id_user)'));
            })
            ->join('kamar as k', function ($join) {
                $join->on('k.id_kamar', '=', DB::raw('COALESCE(ph.id_kamar, p.id_kamar)'));
            })
            ->where('b.qr_token', $token)
            ->where('b.status', 'lunas')
            ->select('b.*', 'u.nama_lengkap', 'k.kode_kamar')
            ->first();

        if (!$pembayaran) {
            abort(404, 'Data pembayaran tidak ditemukan.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('user.pdf_kuitansi', compact('pembayaran'))
                ->setPaper('a5', 'landscape');
        
        return $pdf->stream('kuitansi_' . $pembayaran->no_kuitansi . '.pdf');
    }
}
