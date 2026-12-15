<?php $__env->startSection('title', 'Masuk · Catatan Belajarku'); ?>

<?php $__env->startSection('content'); ?>
<main class="auth-shell">
    <section class="auth-story" aria-label="Tentang Catatan Belajarku">
        <a class="wordmark" href="<?php echo e(route('login')); ?>"><span class="wordmark-mark" aria-hidden="true">C</span> Catatan Belajarku</a>
        <div class="story-copy">
            <p class="story-note">Ruang belajar milikmu</p>
            <h1>Satu tempat untuk semua yang kamu pelajari.</h1>
            <p>Simpan ide, rangkuman, dan hal-hal kecil yang ingin kamu ingat.</p>
        </div>
        <div class="paper-stack" aria-hidden="true"><span></span><span></span><span></span></div>
        <p class="story-footer">Belajar sedikit demi sedikit, setiap hari.</p>
    </section>
    <section class="auth-panel">
        <div class="auth-form-wrap">
            <h2>Selamat datang kembali</h2>
            <p class="form-intro">Masuk untuk melanjutkan catatan belajarmu.</p>
            <?php echo $__env->make('partials.messages', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <form method="POST" action="<?php echo e(route('login.store')); ?>" class="form-stack">
                <?php echo csrf_field(); ?>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" autocomplete="email" required autofocus aria-describedby="email-error">
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error" id="email-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required aria-describedby="password-error">
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error" id="password-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <button class="button button-primary" type="submit">Masuk</button>
            </form>
            <p class="auth-switch">Belum punya akun? <a href="<?php echo e(route('register')); ?>">Daftar</a></p>
        </div>
    </section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\XI\School Projects\BukuCatatan\catatan-web\resources\views\auth\login.blade.php ENDPATH**/ ?>