<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

$payments = DB::table('pembayaran')->where('status', 'lunas')->get();
foreach($payments as $p) {
    $exists = DB::table('kuitansi')->where('id_pembayaran', $p->id_pembayaran)->exists();
    if(!$exists) {
        DB::table('kuitansi')->insert([
            'id_pembayaran' => $p->id_pembayaran,
            'no_kuitansi' => 'KP-' . time() . '-' . $p->id_pembayaran,
            'tanggal_terbit' => date('Y-m-d', strtotime($p->tanggal_bayar ?? now())),
            'diterbitkan_oleh' => 14,
            'qr_token' => Str::random(32),
        ]);
    }
}
echo "Kuitansi generated successfully.\n";
