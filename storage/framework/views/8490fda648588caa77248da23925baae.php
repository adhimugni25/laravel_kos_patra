<?php $__env->startSection('title', 'Daftar Akun - Kosan Patra'); ?>
<?php $__env->startSection('google_btn_text', 'Daftar dengan Google'); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="<?php echo e(asset('Assets/img/logo.jpg')); ?>" alt="Logo Kosan Patra"
                onerror="this.outerHTML='<h3 class=\'text-primary fw-bold\'>Kosan Patra</h3>'">
        </div>

        <h4 class="text-center mb-4">Buat Akun Baru</h4>

        <?php if(session('error')): ?>
            <div class="alert alert-danger" role="alert"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
        <?php if(session('success')): ?>
            <div class="alert alert-success" role="alert"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(url('/register')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required placeholder="Pilih username unik" value="<?php echo e(old('username')); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required placeholder="nama@email.com" value="<?php echo e(old('email')); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Buat password">
            </div>
            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="konfirmasi_password" class="form-control" required
                    placeholder="Ketik ulang password">
            </div>

            <button type="submit" class="btn btn-primary-custom w-100 mb-3">Daftar Sekarang</button>
        </form>

        <?php if(config('services.google.client_id') && config('services.google.client_secret')): ?>
            <div class="auth-divider">ATAU</div>
            <a href="<?php echo e(route('auth.google')); ?>" class="btn btn-google w-100 mb-3 d-flex align-items-center justify-content-center gap-2">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" width="20" alt="Logo Google">
                <?php echo $__env->yieldContent('google_btn_text', 'Daftar dengan Google'); ?>
            </a>
        <?php endif; ?>

        <p class="text-center text-muted mb-0">Sudah punya akun? <a href="<?php echo e(url('/login')); ?>"
                class="text-decoration-none">Masuk di sini</a></p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel_kos_patra\resources\views/auth/register.blade.php ENDPATH**/ ?>