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
            ->join('penghuni as ph', 'b.id_penghuni', '=', 'ph.id_penghuni')
            ->join('kamar as k', 'ph.id_kamar', '=', 'k.id_kamar')
            ->leftJoin('kuitansi as kt', 'b.id_pembayaran', '=', 'kt.id_pembayaran')
            ->where('ph.id_user', auth()->id())
            ->orderBy('b.created_at', 'desc')
            ->select('b.*', 'k.kode_kamar', 'kt.qr_token')
            ->get()
            ->map(function ($item) {
                return (array) $item;
            })
            ->toArray();

        return view('user.tagihan', compact('tagihan'));
    }

    public function verifyKuitansi($token)
    {
        $kuitansi = DB::table('kuitansi')->where('qr_token', $token)->first();
        if (!$kuitansi) {
            abort(404, 'Kuitansi tidak valid atau tidak ditemukan.');
        }

        $pembayaran = DB::table('pembayaran as b')
            ->join('penghuni as ph', 'b.id_penghuni', '=', 'ph.id_penghuni')
            ->join('users as u', 'ph.id_user', '=', 'u.id_user')
            ->join('kamar as k', 'ph.id_kamar', '=', 'k.id_kamar')
            ->where('b.id_pembayaran', $kuitansi->id_pembayaran)
            ->where('b.status', 'lunas')
            ->select('b.*', 'u.nama_lengkap', 'k.kode_kamar')
            ->first();

        if (!$pembayaran) {
            abort(404, 'Data pembayaran tidak ditemukan.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('user.pdf_kuitansi', compact('pembayaran', 'kuitansi'))
                ->setPaper('a5', 'landscape');
        
        return $pdf->stream('kuitansi_' . $kuitansi->no_kuitansi . '.pdf');
    }
}
