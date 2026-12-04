<?php $__env->startSection('title', 'Pusat Bantuan | Kosan Patra'); ?>

<?php $__env->startSection('content'); ?>
<section class="max-w-4xl mx-auto px-gutter py-8 md:py-12">
    <!-- Header -->
    <div class="text-center mb-10">
        <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm">
            <span class="material-symbols-outlined text-[32px]">support_agent</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3 tracking-tight">Pusat Bantuan</h1>
        <p class="text-gray-500 font-medium max-w-lg mx-auto">
            Temukan jawaban untuk pertanyaan umum seputar Kosan Patra atau hubungi admin kami secara langsung.
        </p>
    </div>

    <!-- Kontak Langsung -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-12">
        <a href="https://wa.me/6282117125815" target="_blank" class="flex items-center gap-4 p-5 bg-white border border-gray-200 rounded-2xl shadow-sm hover:border-emerald-300 hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Layanan Cepat</p>
                <h3 class="text-base font-bold text-gray-800">Chat via WhatsApp</h3>
            </div>
        </a>

        <a href="mailto:admin@kosanpatra.com" class="flex items-center gap-4 p-5 bg-white border border-gray-200 rounded-2xl shadow-sm hover:border-blue-300 hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform">
                <span class="material-symbols-outlined text-[24px]">mail</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Pertanyaan Resmi</p>
                <h3 class="text-base font-bold text-gray-800">Kirim Email Admin</h3>
            </div>
        </a>
    </div>

    <!-- FAQ Section -->
    <div>
        <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">help</span>
            Pertanyaan yang Sering Diajukan (FAQ)
        </h2>
        
        <div class="space-y-3" id="accordion-group">
            
            <!-- Item 1 -->
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-all duration-300 group faq-item">
                <button class="w-full px-6 py-4 flex items-center justify-between bg-white hover:bg-gray-50 focus:outline-none transition-colors" onclick="toggleAccordion(this)">
                    <span class="font-semibold text-gray-800 text-left">Bagaimana cara memesan kamar di Kosan Patra?</span>
                    <span class="material-symbols-outlined text-gray-400 transition-transform duration-300 icon-arrow">expand_more</span>
                </button>
                <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                    <div class="px-6 pb-4 pt-1 text-sm text-gray-600 leading-relaxed border-t border-gray-100">
                        Anda dapat melihat daftar kamar di tab "Pilihan Kamar". Jika sudah menemukan kamar yang cocok, klik "Pesan", lengkapi profil Anda, jadwalkan tanggal masuk, lalu unggah bukti transfer. Setelah admin menyetujui, Anda resmi menjadi penghuni!
                    </div>
                </div>
            </div>

            <!-- Item 2 -->
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-all duration-300 group faq-item">
                <button class="w-full px-6 py-4 flex items-center justify-between bg-white hover:bg-gray-50 focus:outline-none transition-colors" onclick="toggleAccordion(this)">
                    <span class="font-semibold text-gray-800 text-left">Apa saja metode pembayaran yang didukung?</span>
                    <span class="material-symbols-outlined text-gray-400 transition-transform duration-300 icon-arrow">expand_more</span>
                </button>
                <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                    <div class="px-6 pb-4 pt-1 text-sm text-gray-600 leading-relaxed border-t border-gray-100">
                        Saat ini kami menerima pembayaran via Transfer Bank (BCA, Mandiri, BNI, BRI) atau e-Wallet yang didukung QRIS. Detail nomor rekening akan ditampilkan di halaman Pembayaran setelah Anda mengklik Pesan Kamar.
                    </div>
                </div>
            </div>

            <!-- Item 3 -->
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-all duration-300 group faq-item">
                <button class="w-full px-6 py-4 flex items-center justify-between bg-white hover:bg-gray-50 focus:outline-none transition-colors" onclick="toggleAccordion(this)">
                    <span class="font-semibold text-gray-800 text-left">Apakah saya bisa berlangganan WiFi?</span>
                    <span class="material-symbols-outlined text-gray-400 transition-transform duration-300 icon-arrow">expand_more</span>
                </button>
                <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                    <div class="px-6 pb-4 pt-1 text-sm text-gray-600 leading-relaxed border-t border-gray-100">
                        Tentu! Anda bisa menambahkan fasilitas WiFi saat proses pemesanan kamar dengan biaya tambahan. Kecepatan WiFi cukup stabil untuk streaming dan kebutuhan kerja/kuliah.
                    </div>
                </div>
            </div>

            <!-- Item 4 -->
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-all duration-300 group faq-item">
                <button class="w-full px-6 py-4 flex items-center justify-between bg-white hover:bg-gray-50 focus:outline-none transition-colors" onclick="toggleAccordion(this)">
                    <span class="font-semibold text-gray-800 text-left">Bolehkah saya membawa teman atau keluarga menginap?</span>
                    <span class="material-symbols-outlined text-gray-400 transition-transform duration-300 icon-arrow">expand_more</span>
                </button>
                <div class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                    <div class="px-6 pb-4 pt-1 text-sm text-gray-600 leading-relaxed border-t border-gray-100">
                        Tamu diperbolehkan berkunjung hingga pukul 22.00 WIB. Untuk menginap, kami memberlakukan kebijakan khusus dengan izin tertulis dari Admin demi kenyamanan penghuni lain.
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    function toggleAccordion(button) {
        const content = button.nextElementSibling;
        const icon = button.querySelector('.icon-arrow');
        
        // Tutup semua yang lain (Optional - bisa dihilangkan jika ingin multi-open)
        document.querySelectorAll('.faq-item > div').forEach((el) => {
            if (el !== content) {
                el.style.maxHeight = null;
                el.previousElementSibling.querySelector('.icon-arrow').classList.remove('rotate-180');
            }
        });

        if (content.style.maxHeight) {
            content.style.maxHeight = null;
            icon.classList.remove('rotate-180');
        } else {
            content.style.maxHeight = content.scrollHeight + "px";
            icon.classList.add('rotate-180');
        }
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Adhi\Documents\backup web\laravel_kos_patra\resources\views/user/bantuan.blade.php ENDPATH**/ ?>