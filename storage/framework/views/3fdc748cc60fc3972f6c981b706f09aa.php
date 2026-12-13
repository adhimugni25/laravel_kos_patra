<?php $__env->startSection('title', 'Tambah Kamar Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    <div class="flex items-center gap-2 mb-6">
        <a href="<?php echo e(url('admin/kamar')); ?>" class="text-gray-400 hover:text-gray-600 transition" title="Kembali ke Manajemen Kamar">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h2 class="text-xl font-bold text-gray-800">Tambah Kamar Baru</h2>
    </div>

    <?php if(session('error')): ?>
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(url('admin/kamar')); ?>" class="space-y-4">
        <?php echo csrf_field(); ?>
        <div>
            <label class="block text-sm font-medium text-gray-700">Kode Kamar</label>
            <input type="text" name="kode_kamar" required placeholder="Contoh: A1-01" value="<?php echo e(old('kode_kamar')); ?>"
                   class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Mode Gedung</label>
            <select name="building_mode" id="building_mode" required class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm bg-white">
                <option value="existing" <?php echo e(old('building_mode', 'existing') === 'existing' ? 'selected' : ''); ?>>Gedung yang sudah ada</option>
                <option value="new" <?php echo e(old('building_mode') === 'new' ? 'selected' : ''); ?>>Gedung baru</option>
            </select>
        </div>

        <div id="existing_building_group">
            <label class="block text-sm font-medium text-gray-700">Gedung</label>
            <select name="kode_gedung" id="existing_kode_gedung" class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm bg-white">
                <option value="" disabled <?php echo e(old('kode_gedung') ? '' : 'selected'); ?>>-- Pilih Gedung --</option>
                <?php $__currentLoopData = $gedung; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($g->kode_gedung); ?>" <?php echo e((string) old('kode_gedung') === (string) $g->kode_gedung ? 'selected' : ''); ?>>
                        <?php echo e($g->nama_gedung); ?> (Blok <?php echo e($g->kode_gedung); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div id="new_building_group" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Kode Gedung Baru</label>
                <input type="text" name="kode_gedung" id="new_kode_gedung" maxlength="10" placeholder="Contoh: E"
                       value="<?php echo e(old('building_mode') === 'new' ? old('kode_gedung') : ''); ?>"
                       class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Gedung Baru</label>
                <input type="text" name="nama_gedung" maxlength="50" placeholder="Contoh: Gedung E"
                       value="<?php echo e(old('nama_gedung')); ?>"
                       class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Jenis Kelamin Gedung</label>
                <select name="jenis_kelamin_gedung" class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm bg-white">
                    <option value="L" <?php echo e(old('jenis_kelamin_gedung') === 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                    <option value="P" <?php echo e(old('jenis_kelamin_gedung') === 'P' ? 'selected' : ''); ?>>Perempuan</option>
                    <option value="Umum" <?php echo e(old('jenis_kelamin_gedung', 'Umum') === 'Umum' ? 'selected' : ''); ?>>Umum</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Lantai</label>
            <input type="number" name="lantai" required placeholder="Contoh: 1" value="<?php echo e(old('lantai')); ?>"
                   class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Harga Sewa (Rp)</label>
            <input type="number" name="harga_sewa" required placeholder="Contoh: 500000" value="<?php echo e(old('harga_sewa')); ?>"
                   class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Nomor Urut</label>
            <input type="number" name="nomor_urut" required min="1" value="<?php echo e(old('nomor_urut')); ?>"
                   class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Status Awal Kamar</label>
            <select name="status" class="w-full mt-1 p-2.5 border border-gray-300 rounded-lg text-sm bg-white">
                <option value="tersedia" <?php echo e(old('status') == 'tersedia' ? 'selected' : ''); ?>>Tersedia (Kosong)</option>
                <option value="maintenance" <?php echo e(old('status') == 'maintenance' ? 'selected' : ''); ?>>Maintenance (Perbaikan)</option>
                <option value="dipesan" <?php echo e(old('status') == 'dipesan' ? 'selected' : ''); ?>>Dipesan</option>
                <option value="ditempati" <?php echo e(old('status') == 'ditempati' ? 'selected' : ''); ?>>Ditempati</option>
            </select>
        </div>

        <div class="flex gap-3 pt-4">
            <a href="<?php echo e(url('admin/kamar')); ?>" class="w-1/3 text-center bg-gray-100 text-gray-700 py-2.5 rounded-lg font-semibold hover:bg-gray-200 transition text-sm flex items-center justify-center">
                Batal
            </a>
            <button type="submit" class="w-2/3 bg-blue-600 text-white py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition text-sm shadow-sm">
                Simpan Kamar
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mode = document.getElementById('building_mode');
        const existingGroup = document.getElementById('existing_building_group');
        const newGroup = document.getElementById('new_building_group');

        function toggleBuildingGroups() {
            const isNew = mode.value === 'new';
            existingGroup.style.display = isNew ? 'none' : '';
            newGroup.style.display = isNew ? '' : 'none';
            existingGroup.querySelectorAll('input, select').forEach(function (el) { el.disabled = isNew; });
            newGroup.querySelectorAll('input, select').forEach(function (el) { el.disabled = !isNew; });
        }

        mode.addEventListener('change', toggleBuildingGroups);
        toggleBuildingGroups();
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/admin/tambah_kamar.blade.php ENDPATH**/ ?>