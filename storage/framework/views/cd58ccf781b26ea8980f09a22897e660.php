<?php $__env->startSection('content'); ?>
<style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; padding: 20px; color: #333; }
        .container { max-width: 500px; margin: 0 auto; background: #fff; padding: 35px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        
        /* Header Icon Styling */
        .header-box { text-align: center; margin-bottom: 25px; }
        .icon-circle { width: 80px; height: 80px; background: #e7f1ff; color: #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 32px; }
        .header-box h2 { margin: 0; color: #2d3436; }
        
        .section-title { font-size: 0.75em; font-weight: 700; color: #b2bec3; text-transform: uppercase; margin: 25px 0 15px; letter-spacing: 1px; }
        .form-group { position: relative; margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9em; }
        .form-group input { width: 100%; padding: 12px 15px; border: 1.5px solid #dfe6e9; border-radius: 10px; box-sizing: border-box; transition: 0.3s; }
        .form-group input:focus { border-color: #0d6efd; outline: none; box-shadow: 0 0 0 3px rgba(13,110,253,0.1); }
        .toggle-pass { position: absolute; right: 15px; top: 40px; cursor: pointer; color: #b2bec3; }

        .helper-text { background: #f8f9fa; padding: 12px; border-radius: 8px; color: #636e72; font-size: 0.85em; margin-bottom: 20px; border-left: 4px solid #0d6efd; }
        
        .btn-group { display: flex; gap: 10px; margin-top: 30px; }
        .btn { flex: 1; padding: 12px; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: 0.3s; }
        .btn-save { background: #0d6efd; color: white; flex: 2; }
        .btn-save:hover { background: #0b5ed7; }
        .btn-back { background: #e9ecef; color: #495057; }
        .btn-back:hover { background: #dee2e6; }
        
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-size: 0.9em; }
        .alert-error { background: #fee2e2; color: #b91c1c; }
        .alert-success { background: #dcfce7; color: #15803d; }
    </style>

<div class="container mt-5">
    <div class="header-box">
        <div class="icon-circle">
            <i class="fa-solid fa-user-gear"></i>
        </div>
        <h2>Pengaturan Akun</h2>
    </div>

    <?php if($message): ?>
        <div class="alert alert-<?php echo e($message_type); ?>"><?php echo e($message); ?></div>
    <?php endif; ?>
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-error"><?php echo e(session('error')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-error">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('verifikasi-identitas.update')); ?>">
        <?php echo csrf_field(); ?>
        <div class="section-title">KREDENSIAL</div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?php echo e(auth()->user()->username); ?>" required>
        </div>

        <div class="section-title">KEAMANAN PASSWORD</div>
        <div class="helper-text">
            <i class="fa-solid fa-circle-info"></i> Kosongkan kolom jika tidak ingin mengubah password.
        </div>
        <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="new_password" id="new_pass" placeholder="••••••••">
            <i class="fa-solid fa-eye toggle-pass" onclick="togglePass('new_pass')"></i>
        </div>
        <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="confirm_password" id="conf_pass" placeholder="••••••••">
            <i class="fa-solid fa-eye toggle-pass" onclick="togglePass('conf_pass')"></i>
        </div>

        <div class="section-title">VERIFIKASI OTORITAS</div>
        <div class="form-group">
            <label>Password Sekarang *</label>
            <input type="password" name="old_password" required placeholder="Wajib untuk menyimpan perubahan">
        </div>

        <div class="btn-group">
            <button type="button" onclick="window.history.back()" class="btn btn-back">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </button>
            <button type="submit" class="btn btn-save">
                <i class="fa-solid fa-floppy-disk"></i> Simpan
            </button>
        </div>
    </form>
</div>

<script>
    function togglePass(id) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/user/verifikasi_identitas.blade.php ENDPATH**/ ?>