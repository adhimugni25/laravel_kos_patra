@extends('layouts.user')
@section('content')

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwalkan Survei - Kosan Patra</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>
<body class="bg-gray-50 font-sans min-h-screen flex flex-col justify-between">

    <header class="bg-white shadow-sm py-4 px-6 flex justify-between items-center">
        <a href="index.php" class="flex items-center gap-2 decoration-none">
            <img src="Assets/img/logo.png" alt="Logo Kosan Patra" class="h-8 w-auto" onerror="this.style.display='none'">
            <span class="text-xl font-bold text-blue-600">Kosan Patra</span>
        </a>
        <a href="dashboard.php" class="text-gray-600 hover:text-blue-600 flex items-center gap-1 text-sm font-medium transition-colors">
            <span class="material-symbols-outlined !text-[18px] !leading-none align-middle">arrow_back</span>
            <span class="!leading-none">Kembali</span>
        </a>
    </header>

    <main class="flex-grow flex items-center justify-center p-4 my-8">
        <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6 md:p-8 border border-gray-100">
            
            <div class="text-center mb-8">
                <div class="inline-flex p-3 bg-blue-50 text-blue-600 rounded-full mb-3">
                    <span class="material-symbols-outlined !text-[32px] !leading-none">calendar_month</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Atur Jadwal Survei</h1>
                <p class="text-gray-500 text-sm mt-1">Pilih waktu terbaik Anda untuk melihat langsung fasilitas Kosan Patra</p>
            </div>

            
                
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-start gap-3">
                        <span class="material-symbols-outlined !text-[20px] !leading-none mt-0.5">check_circle</span>
                        <p class="text-sm font-medium"></p>
                    </div>
                
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-start gap-3">
                        <span class="material-symbols-outlined !text-[20px] !leading-none mt-0.5">error</span>
                        <p class="text-sm font-medium"></p>
                    </div>
                
            

            <form action="" method="POST" class="space-y-5">
                
                <div>
                    <label for="nama" class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" required value="" placeholder="Masukkan nama lengkap Anda"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-gray-800 placeholder-gray-400">
                </div>

                <div>
                    <label for="whatsapp" class="block text-sm font-semibold text-gray-700 mb-1">Nomor WhatsApp</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-gray-400 text-sm font-medium border-r border-gray-200 pr-2">+62</span>
                        <input type="tel" id="whatsapp" name="whatsapp" required value="" placeholder="8123456789"
                               class="w-full pl-16 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-gray-800 placeholder-gray-400">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal" class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Kunjungan</label>
                        <input type="date" id="tanggal" name="tanggal" required min=""
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-gray-800">
                    </div>

                    <div>
                        <label for="jam" class="block text-sm font-semibold text-gray-700 mb-1">Jam Kunjungan</label>
                        <select id="jam" name="jam" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-gray-800 bg-white">
                            <option value="" disabled selected>Pilih jam</option>
                            <option value="09:00">09:00 WIB</option>
                            <option value="11:00">11:00 WIB</option>
                            <option value="14:00">14:00 WIB</option>
                            <option value="16:00">16:00 WIB</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="catatan" class="block text-sm font-semibold text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                    <textarea id="catatan" name="catatan" rows="3" placeholder="Contoh: Saya ingin melihat Gedung A lantai 2..."
                              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-gray-800 placeholder-gray-400 resize-none"></textarea>
                </div>

                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 px-4 rounded-xl shadow-lg shadow-blue-200 transition-all transform active:scale-[0.99] flex items-center justify-center gap-2 whitespace-nowrap mt-2 cursor-pointer">
                    <span class="material-symbols-outlined !text-[22px] !leading-none align-middle">done_all</span>
                    <span class="!leading-none">Konfirmasi Jadwal</span>
                </button>
            </form>

        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-4 text-center text-xs text-gray-400">
        &copy;  Kosan Patra. All rights reserved.
    </footer>

</body>
</html>
@endsection