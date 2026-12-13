<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TagihanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function editProfil()
    {
        $user = (array) DB::table('users')->where('id_user', auth()->id())->first();

        $missing = auth()->user()->missingProfileFields();

        return view('user.edit_profil', compact('user', 'missing'));
    }

    public function updateProfil(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'nama_lengkap'    => 'required|string|max:100',
            'nik'             => ['required', 'digits:16', Rule::unique('users', 'nik')->ignore($user->id_user, 'id_user')],
            'no_hp'           => 'required|string|max:20',
            'jenis_kelamin'   => 'required|in:L,P',
            'status_pengguna' => 'required|in:mahasiswa,non_mahasiswa',
            'universitas'     => 'required|string|max:150',
            'alamat_asal'     => 'required|string|max:500',
            'tanggal_lahir'   => 'nullable|date|before:today',
            'foto_profil'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_ktp'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'nik.digits'   => 'NIK harus terdiri dari 16 digit angka.',
            'foto_ktp.max' => 'Ukuran foto KTP maksimal 5 MB.',
        ]);

        unset($data['foto_profil'], $data['foto_ktp']);

        if ($request->hasFile('foto_profil')) {
            $data['foto_profil'] = $request->file('foto_profil')->store('profil', 'public');
        }
        if ($request->hasFile('foto_ktp')) {
            $data['foto_ktp'] = $request->file('foto_ktp')->store('ktp', 'public');
        }

        // Hitung kelengkapan berdasarkan data terbaru + data lama.
        $merged = array_merge($user->only(array_keys(User::requiredProfileFields())), $data);
        $lengkap = collect(User::requiredProfileFields())
            ->keys()
            ->every(fn ($column) => filled($merged[$column] ?? null));

        $data['profil_lengkap'] = $lengkap;
        $data['updated_at']     = now();

        DB::table('users')->where('id_user', $user->id_user)->update($data);

        session([
            'profil_lengkap' => $lengkap,
            'nama_lengkap'   => $data['nama_lengkap'],
            'no_hp'          => $data['no_hp'],
        ]);

        return redirect()->route('profil')->with(
            'success',
            $lengkap
                ? 'Informasi pribadi berhasil disimpan. Data Anda sudah lengkap dan siap digunakan untuk memesan kamar.'
                : 'Informasi pribadi berhasil disimpan. Lengkapi seluruh data wajib agar dapat memesan kamar.'
        );
    }

    public function updateAkun(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'username'       => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id_user, 'id_user')],
            'old_password'   => 'required',
            'new_password'   => 'nullable|min:8|same:confirm_password',
            'confirm_password' => 'nullable',
        ], [
            'username.unique'     => 'Username sudah digunakan akun lain.',
            'new_password.min'    => 'Password baru minimal 8 karakter.',
            'new_password.same'   => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (!Hash::check($request->input('old_password'), $user->password)) {
            return back()->with('error', 'Password saat ini salah. Perubahan tidak disimpan.');
        }

        $payload = [
            'username'   => $request->input('username'),
            'updated_at' => now(),
        ];

        if ($request->filled('new_password')) {
            $payload['password'] = Hash::make($request->input('new_password'));
        }

        DB::table('users')->where('id_user', $user->id_user)->update($payload);
        session(['username' => $payload['username']]);

        return redirect()->route('verifikasi-identitas')->with('success', 'Pengaturan akun berhasil diperbarui.');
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
        return view('user.verifikasi_identitas', [
            'message'      => session('message', ''),
            'message_type' => session('message_type', ''),
        ]);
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
        $service = app(TagihanService::class);

        $penghuniAktif = DB::table('penghuni')
            ->where('id_user', auth()->id())
            ->where('status', 'aktif')
            ->orderByDesc('tanggal_masuk')
            ->first();

        $baris = [];

        if ($penghuniAktif) {
            $service->pastikanTagihanBerikutnya($penghuniAktif);
            $baris = $service->jadwalTagihan($penghuniAktif);
        }

        $tagihanBerikutnya = null;

        foreach ($baris as $row) {
            if (!$row['terkunci'] && $row['status_key'] !== 'lunas') {
                $tagihanBerikutnya = $row;
                break;
            }
        }

        $mendatang = collect($baris)
            ->filter(fn ($row) => $row['terkunci'])
            ->values();

        $riwayat = collect($baris)
            ->filter(fn ($row) => !$row['terkunci'] && $row['status_key'] === 'lunas')
            ->sortByDesc(fn ($row) => $row['periode_tahun'] * 100 + $row['periode_bulan'])
            ->values();

        // Tagihan dari masa sewa lama atau pembayaran yang tidak masuk jadwal aktif.
        $idJadwal = collect($baris)->pluck('id_pembayaran')->filter()->all();

        $lain = $this->paymentBaseQuery()
            ->where(function ($query) {
                $query->where('ph.id_user', auth()->id())->orWhere('p.id_user', auth()->id());
            })
            ->when(!empty($idJadwal), function ($query) use ($idJadwal) {
                $query->whereNotIn('b.id_pembayaran', $idJadwal);
            })
            ->orderByDesc('b.created_at')
            ->get()
            ->map(fn ($item) => $this->barisDariPembayaran($item, $service));

        $riwayatLain = collect($lain)->values();

        return view('user.tagihan', compact(
            'penghuniAktif', 'tagihanBerikutnya', 'mendatang', 'riwayat', 'riwayatLain'
        ));
    }

    public function updateWifi(Request $request, $id)
    {
        $request->validate([
            'pakai_wifi' => 'required|boolean',
        ]);

        $pembayaran = $this->paymentBaseQuery()
            ->where('b.id_pembayaran', (int) $id)
            ->where(function ($query) {
                $query->where('ph.id_user', auth()->id())->orWhere('p.id_user', auth()->id());
            })
            ->first();

        if (!$pembayaran) {
            abort(404, 'Tagihan tidak ditemukan.');
        }

        if ($pembayaran->status !== 'belum_lunas' || !empty($pembayaran->bukti_bayar)) {
            return back()->with('error', 'Pilihan WiFi tidak dapat diubah karena tagihan sudah dibayar atau sedang diverifikasi.');
        }

        // Hanya tagihan terbuka (belum lunas paling awal) yang boleh diubah.
        $adaTagihanLebihAwal = DB::table('pembayaran')
            ->where('id_penghuni', $pembayaran->id_penghuni)
            ->where('status', 'belum_lunas')
            ->where('id_pembayaran', '<>', $pembayaran->id_pembayaran)
            ->where(function ($query) use ($pembayaran) {
                $query->where('periode_tahun', '<', $pembayaran->periode_tahun)
                    ->orWhere(function ($sub) use ($pembayaran) {
                        $sub->where('periode_tahun', $pembayaran->periode_tahun)
                            ->where('periode_bulan', '<', $pembayaran->periode_bulan);
                    });
            })
            ->exists();

        if ($adaTagihanLebihAwal) {
            return back()->with('error', 'Selesaikan tagihan bulan sebelumnya terlebih dahulu.');
        }

        $pakaiWifi = $request->boolean('pakai_wifi');
        $biayaWifi = $pakaiWifi ? app(TagihanService::class)->biayaWifi() : 0.0;

        DB::table('pembayaran')->where('id_pembayaran', $pembayaran->id_pembayaran)->update([
            'tagihan_wifi'  => $biayaWifi,
            'total_tagihan' => (float) $pembayaran->tagihan_sewa + $biayaWifi,
        ]);

        if (!empty($pembayaran->id_penghuni)) {
            DB::table('penghuni')
                ->where('id_penghuni', $pembayaran->id_penghuni)
                ->update(['pakai_wifi' => $pakaiWifi]);
        }

        return back()->with('success', 'Pilihan WiFi bulan ini berhasil disimpan.');
    }

    public function uploadBuktiBayar(Request $request, $id)
    {
        $request->validate([
            'bukti_bayar' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'bukti_bayar.max' => 'Ukuran bukti pembayaran maksimal 5 MB.',
        ]);

        $milikUser = $this->paymentBaseQuery()
            ->where('b.id_pembayaran', (int) $id)
            ->where(function ($query) {
                $query->where('ph.id_user', auth()->id())->orWhere('p.id_user', auth()->id());
            })
            ->first();

        if (!$milikUser) {
            abort(404, 'Tagihan tidak ditemukan.');
        }

        if ($milikUser->status === 'lunas') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        // Hanya tagihan belum lunas paling awal yang boleh dibayar.
        $adaTagihanLebihAwal = DB::table('pembayaran')
            ->where('id_penghuni', $milikUser->id_penghuni)
            ->where('status', 'belum_lunas')
            ->where('id_pembayaran', '<>', $milikUser->id_pembayaran)
            ->where(function ($query) use ($milikUser) {
                $query->where('periode_tahun', '<', $milikUser->periode_tahun)
                    ->orWhere(function ($sub) use ($milikUser) {
                        $sub->where('periode_tahun', $milikUser->periode_tahun)
                            ->where('periode_bulan', '<', $milikUser->periode_bulan);
                    });
            })
            ->exists();

        if ($adaTagihanLebihAwal) {
            return back()->with('error', 'Selesaikan tagihan bulan sebelumnya terlebih dahulu.');
        }

        $path = $request->file('bukti_bayar')->store('bukti_bayar', 'public');

        DB::table('pembayaran')->where('id_pembayaran', $id)->update([
            'bukti_bayar' => $path,
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Admin akan memverifikasi pembayaran Anda.');
    }

    public function kuitansi($id)
    {
        $pembayaran = $this->findReceipt($id);

        if (!$pembayaran) {
            abort(404, 'Kuitansi tidak ditemukan.');
        }

        return view('user.kuitansi', compact('pembayaran'));
    }

    public function kuitansiPdf($id)
    {
        $pembayaran = $this->findReceipt($id);

        if (!$pembayaran) {
            abort(404, 'Kuitansi tidak ditemukan.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('user.pdf_kuitansi', compact('pembayaran'))
            ->setPaper('a5', 'landscape');

        return $pdf->stream('kuitansi_' . ($pembayaran->no_kuitansi ?: $pembayaran->id_pembayaran) . '.pdf');
    }

    /**
     * Cari kuitansi milik pengguna yang sedang login.
     * Admin boleh membuka kuitansi penghuni mana pun (mis. dari halaman verifikasi QR).
     */
    private function findReceipt($id)
    {
        $query = $this->paymentBaseQuery()->where('b.id_pembayaran', (int) $id);

        if (auth()->user()?->role !== 'admin') {
            $query->where(function ($query) {
                $query->where('ph.id_user', auth()->id())->orWhere('p.id_user', auth()->id());
            });
        }

        return $query->first();
    }

    public function verifyKuitansi($token)
    {
        $pembayaran = $this->paymentBaseQuery()
            ->where('b.qr_token', $token)
            ->where('b.status', 'lunas')
            ->first();

        if (!$pembayaran) {
            abort(404, 'Data pembayaran tidak ditemukan.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('user.pdf_kuitansi', compact('pembayaran'))
            ->setPaper('a5', 'landscape');

        return $pdf->stream('kuitansi_' . ($pembayaran->no_kuitansi ?: $pembayaran->id_pembayaran) . '.pdf');
    }

    public function verifyKuitansiView($token)
    {
        $pembayaran = $this->paymentBaseQuery()
            ->where('b.qr_token', $token)
            ->where('b.status', 'lunas')
            ->first();

        if (!$pembayaran) {
            abort(404, 'Data pembayaran tidak ditemukan.');
        }

        return view('user.kuitansi', compact('pembayaran'));
    }

    private function paymentBaseQuery()
    {
        return DB::table('pembayaran as b')
            ->leftJoin('penghuni as ph', 'b.id_penghuni', '=', 'ph.id_penghuni')
            ->leftJoin('pemesanan as p', 'b.id_pemesanan', '=', 'p.id_pemesanan')
            ->leftJoin('users as u', function ($join) {
                $join->on('u.id_user', '=', DB::raw('COALESCE(ph.id_user, p.id_user)'));
            })
            ->leftJoin('kamar as k', function ($join) {
                $join->on('k.id_kamar', '=', DB::raw('COALESCE(ph.id_kamar, p.id_kamar)'));
            })
            ->select('b.*', 'u.nama_lengkap', 'u.nik', 'u.no_hp', 'k.kode_kamar');
    }

    private function barisDariPembayaran(object $pembayaran, TagihanService $service): array
    {
        $status = $service->statusTagihan($pembayaran);

        return [
            'id_pembayaran'       => (int) $pembayaran->id_pembayaran,
            'periode_bulan'       => (int) $pembayaran->periode_bulan,
            'periode_tahun'       => (int) $pembayaran->periode_tahun,
            'tanggal_jatuh_tempo' => $pembayaran->tanggal_jatuh_tempo,
            'total_tagihan'       => (float) $pembayaran->total_tagihan,
            'tagihan_sewa'        => (float) $pembayaran->tagihan_sewa,
            'tagihan_wifi'        => (float) $pembayaran->tagihan_wifi,
            'status_key'          => $status['key'],
            'status_label'        => $status['label'],
            'sisa_hari'           => $status['sisa_hari'],
            'countdown_ts'        => $status['countdown_ts'],
            'terkunci'            => false,
            'bisa_bayar'          => false,
            'bukti_bayar'         => $pembayaran->bukti_bayar,
            'no_kuitansi'         => $pembayaran->no_kuitansi,
            'qr_token'            => $pembayaran->qr_token,
            'kode_kamar'          => $pembayaran->kode_kamar ?? null,
        ];
    }
}
