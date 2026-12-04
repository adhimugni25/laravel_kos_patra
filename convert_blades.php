<?php
$files = [
    'resources/views/user/pesan_kamar.blade.php',
    'resources/views/user/jadwal_survei.blade.php',
    'resources/views/user/edit_profil.blade.php',
    'resources/views/user/verifikasi_identitas.blade.php',
    'resources/views/user/status_sewa.blade.php',
    'resources/views/user/tagihan.blade.php',
];

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);
    
    // Find the first HTML tag and cut everything before it.
    if (preg_match('/(<style>|<div|<form|<h2)/i', $content, $matches, PREG_OFFSET_CAPTURE)) {
        $firstTagPos = $matches[0][1];
        $content = substr($content, $firstTagPos);
    }
    
    // Replace short echo tags: <?= $var ?> to {{ $var }}
    $content = preg_replace('/<\?=\s*(.*?)\s*\?>/', '{{ $1 }}', $content);
    
    // Convert dashboard.php links
    $content = preg_replace('/dashboard\.php\?page=([a-z_]+)&id=<\?=\s*(.*?)\s*\?>/', '{{ url(\'$1/\'.$2) }}', $content);
    $content = preg_replace('/dashboard\.php\?page=([a-z_]+)&id=\{\{\s*(.*?)\s*\}\}/', '{{ url(\'$1/\'.$2) }}', $content);
    $content = str_replace('dashboard.php?page=pilihan_kamar', '{{ url(\'pilihan-kamar\') }}', $content);
    $content = str_replace('dashboard.php?page=beranda', '{{ url(\'/\') }}', $content);
    $content = preg_replace('/dashboard\.php\?page=([a-z_]+)/', '{{ url(\'$1\') }}', $content);

    // Convert process links
    $content = str_replace('proses_pemesanan.php', '{{ url(\'pesan-kamar\') }}', $content);

    // Wrap in layouts
    $newContent = "@extends('layouts.user')\n\n@section('content')\n" . $content . "\n@endsection\n";
    
    file_put_contents($file, $newContent);
    echo "Converted: $file\n";
}
