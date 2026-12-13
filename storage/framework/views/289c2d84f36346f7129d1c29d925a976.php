<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-center p-4 my-8">
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6 md:p-8 border border-gray-100">
        
        <div class="text-center mb-8">
            <div class="inline-flex p-3 bg-blue-50 text-blue-600 rounded-full mb-3">
                <span class="material-symbols-outlined" style="font-size:32px">calendar_month</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Atur Jadwal Survei</h1>
            <p class="text-gray-500 text-sm mt-1">Pilih waktu terbaik Anda untuk melihat langsung fasilitas Kosan Patra</p>
        </div>

        <?php if($alert_message): ?>
            <?php if($alert_type === 'sukses'): ?>
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-start gap-3">
                    <span class="material-symbols-outlined" style="font-size:20px;margin-top:2px">check_circle</span>
                    <p class="text-sm font-medium"><?php echo e($alert_message); ?></p>
                </div>
            <?php else: ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-start gap-3">
                    <span class="material-symbols-outlined" style="font-size:20px;margin-top:2px">error</span>
                    <p class="text-sm font-medium"><?php echo e($alert_message); ?></p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form action="<?php echo e(route('survei.store')); ?>" method="POST" class="space-y-5">
            <?php echo csrf_field(); ?>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <?php if(!empty($nama)): ?>
                    <p class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-800"><?php echo e($nama); ?></p>
                <?php else: ?>
                    <input type="text" id="nama" name="nama" required value="<?php echo e(old('nama')); ?>"
                           placeholder="Masukkan nama lengkap Anda"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-gray-800 placeholder-gray-400">
                <?php endif; ?>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor WhatsApp</label>
                <?php if(!empty($no_hp)): ?>
                    <p class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-800"><?php echo e($no_hp); ?></p>
                <?php else: ?>
                    <input type="tel" id="no_hp" name="no_hp" required value="<?php echo e(old('no_hp')); ?>"
                           placeholder="Contoh: 081234567890"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-gray-800 placeholder-gray-400">
                <?php endif; ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal" class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Kunjungan</label>
                    <input type="date" id="tanggal" name="tanggal" required min="<?php echo e(date('Y-m-d')); ?>"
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
                <textarea id="catatan" name="catatan" rows="3"
                          placeholder="Contoh: Saya ingin melihat Gedung A lantai 2..."
                          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-gray-800 placeholder-gray-400 resize-none"></textarea>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 px-4 rounded-xl shadow-lg shadow-blue-200 transition-all active:scale-[0.99] flex items-center justify-center gap-2 whitespace-nowrap mt-2 cursor-pointer">
                <span class="material-symbols-outlined" style="font-size:22px">done_all</span>
                <span>Konfirmasi Jadwal</span>
            </button>
        </form>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/survei.blade.php ENDPATH**/ ?>