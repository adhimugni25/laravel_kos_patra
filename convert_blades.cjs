const fs = require('fs');

const files = [
    'resources/views/user/pesan_kamar.blade.php',
    'resources/views/user/jadwal_survei.blade.php',
    'resources/views/user/edit_profil.blade.php',
    'resources/views/user/verifikasi_identitas.blade.php',
    'resources/views/user/status_sewa.blade.php',
    'resources/views/user/tagihan.blade.php',
];

for (const file of files) {
    if (!fs.existsSync(file)) continue;
    let content = fs.readFileSync(file, 'utf8');

    // Find the first HTML tag and cut everything before it
    const match = content.match(/(<style>|<div|<form|<h2)/i);
    if (match) {
        content = content.substring(match.index);
    }

    // Replace short echo tags: <?= $var ?> to {{ $var }}
    content = content.replace(/<\?=\s*(.*?)\s*\?>/g, '{{ $1 }}');
    
    // Convert dashboard.php links
    content = content.replace(/dashboard\.php\?page=([a-z_]+)&id=\{\{\s*(.*?)\s*\}\}/g, "{{ url('$1/' . $2) }}");
    content = content.replace(/dashboard\.php\?page=([a-z_]+)&id=<\?=\s*(.*?)\s*\?>/g, "{{ url('$1/' . $2) }}");
    content = content.replace(/dashboard\.php\?page=pilihan_kamar/g, "{{ url('pilihan-kamar') }}");
    content = content.replace(/dashboard\.php\?page=beranda/g, "{{ url('/') }}");
    content = content.replace(/dashboard\.php\?page=([a-z_]+)/g, "{{ url('$1') }}");

    // Convert process links
    content = content.replace(/proses_pemesanan\.php/g, "{{ url('pesan-kamar') }}");

    // Layouts
    const newContent = "@extends('layouts.user')\n\n@section('content')\n" + content + "\n@endsection\n";
    
    fs.writeFileSync(file, newContent);
    console.log(`Converted: ${file}`);
}
