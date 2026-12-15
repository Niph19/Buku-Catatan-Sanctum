<?php $__env->startSection('title', 'Daftar · Catatan Belajarku'); ?>

<?php $__env->startSection('content'); ?>
<main class="auth-shell">
    <section class="auth-story" aria-label="Tentang Catatan Belajarku">
        <a class="wordmark" href="<?php echo e(route('login')); ?>"><span class="wordmark-mark" aria-hidden="true">C</span> Catatan Belajarku</a>
        <div class="story-copy">
            <p class="story-note">Mulai dari satu catatan</p>
            <h1>Ruang kecil untuk ide-ide besarmu.</h1>
            <p>Buat akun dan kumpulkan semua yang sedang kamu pelajari.</p>
        </div>
        <div class="paper-stack" aria-hidden="true"><span></span><span></span><span></span></div>
        <p class="story-footer">Belajar sedikit demi sedikit, setiap hari.</p>
    </section>
    <section class="auth-panel">
        <div class="auth-form-wrap">
            <h2>Buat akunmu</h2>
            <p class="form-intro">Mulai menulis catatan belajarmu hari ini.</p>
            <?php echo $__env->make('partials.messages', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <form method="POST" action="<?php echo e(route('register.store')); ?>" class="form-stack">
                <?php echo csrf_field(); ?>
                <div class="field">
                    <label for="name">Nama</label>
                    <input id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" autocomplete="name" maxlength="255" required autofocus aria-describedby="name-error">
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error" id="name-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" autocomplete="email" required aria-describedby="email-error">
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
                    <label for="password">Password <span class="label-hint">(minimal 8 karakter)</span></label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required aria-describedby="password-error">
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error" id="password-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="password_confirmation">Ulangi password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                </div>
                <button class="button button-primary" type="submit">Buat akun</button>
            </form>
            <p class="auth-switch">Sudah punya akun? <a href="<?php echo e(route('login')); ?>">Masuk</a></p>
        </div>
    </section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\XI\School Projects\BukuCatatan\catatan-web\resources\views\auth\register.blade.php ENDPATH**/ ?>