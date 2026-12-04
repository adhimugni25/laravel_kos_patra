import os
import re

files = [
    'resources/views/user/pesan_kamar.blade.php',
    'resources/views/user/jadwal_survei.blade.php',
    'resources/views/user/edit_profil.blade.php',
    'resources/views/user/verifikasi_identitas.blade.php',
    'resources/views/user/status_sewa.blade.php',
    'resources/views/user/tagihan.blade.php',
]

for file_path in files:
    if not os.path.exists(file_path):
        continue
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Find the first HTML tag and cut everything before it
    match = re.search(r'(<style>|<div|<form|<h2)', content, re.IGNORECASE)
    if match:
        content = content[match.start():]

    # Replace short echo tags: <?= $var ?> to {{ $var }}
    content = re.sub(r'<\?=\s*(.*?)\s*\?>', r'{{ \1 }}', content)
    
    # Convert dashboard.php links
    content = re.sub(r'dashboard\.php\?page=([a-z_]+)&id=\{\{\s*(.*?)\s*\}\}', r"{{ url('\1/' . \2) }}", content)
    content = re.sub(r'dashboard\.php\?page=([a-z_]+)&id=<\?=\s*(.*?)\s*\?>', r"{{ url('\1/' . \2) }}", content)
    content = content.replace('dashboard.php?page=pilihan_kamar', "{{ url('pilihan-kamar') }}")
    content = content.replace('dashboard.php?page=beranda', "{{ url('/') }}")
    content = re.sub(r'dashboard\.php\?page=([a-z_]+)', r"{{ url('\1') }}", content)

    # Convert process links
    content = content.replace('proses_pemesanan.php', "{{ url('pesan-kamar') }}")

    # Layouts
    new_content = "@extends('layouts.user')\n\n@section('content')\n" + content + "\n@endsection\n"
    
    with open(file_path, 'w', encoding='utf-8') as f:
        f.write(new_content)
    print(f"Converted: {file_path}")
