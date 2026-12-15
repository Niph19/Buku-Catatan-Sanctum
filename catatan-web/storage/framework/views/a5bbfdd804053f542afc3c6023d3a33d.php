<?php $__env->startSection('title', 'Catatanku · Catatan Belajarku'); ?>

<?php $__env->startSection('content'); ?>
<div class="dashboard-shell">
    <header class="topbar">
        <a class="wordmark" href="<?php echo e(route('dashboard')); ?>"><span class="wordmark-mark" aria-hidden="true">C</span> Catatan Belajarku</a>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button class="button button-quiet" type="submit">Logout</button>
        </form>
    </header>
    <main class="dashboard-main">
        <div class="welcome-block">
            <p class="story-note">Ruang belajarmu</p>
            <h1>Halo, <?php echo e($user['name'] ?? 'teman belajar'); ?></h1>
            <p>Tulis apa yang ingin kamu ingat.</p>
        </div>
        <?php echo $__env->make('partials.messages', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($loadError): ?>
            <p class="notice notice-error" role="alert"><?php echo e($loadError); ?></p>
        <?php endif; ?>
        <div class="workspace">
            <section class="compose-panel" aria-labelledby="compose-heading">
                <h2 id="compose-heading">Tulis catatan</h2>
                <form method="POST" action="<?php echo e(route('catatan.store')); ?>" class="form-stack">
                    <?php echo csrf_field(); ?>
                    <div class="field">
                        <label for="judul">Judul</label>
                        <input id="judul" name="judul" type="text" value="<?php echo e(old('judul')); ?>" maxlength="100" required aria-describedby="judul-error">
                        <?php $__errorArgs = ['judul'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error" id="judul-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="field">
                        <label for="isi">Isi catatan</label>
                        <textarea id="isi" name="isi" rows="8" required aria-describedby="isi-error"><?php echo e(old('isi')); ?></textarea>
                        <?php $__errorArgs = ['isi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error" id="isi-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <button class="button button-primary" type="submit">Simpan catatan</button>
                </form>
            </section>
            <section class="notes-panel" aria-labelledby="notes-heading">
                <div class="section-heading">
                    <h2 id="notes-heading">Catatanku</h2>
                    <span class="note-count"><?php echo e($notesAvailable ? count($catatan).' catatan' : 'Tidak tersedia'); ?></span>
                </div>
                <?php if(! $notesAvailable): ?>
                    <div class="empty-state">
                        <h3>Daftar catatan tidak tersedia</h3>
                        <p>Periksa koneksi API, lalu muat ulang halaman.</p>
                    </div>
                <?php elseif(empty($catatan)): ?>
                    <div class="empty-state">
                        <span class="empty-mark" aria-hidden="true">✳</span>
                        <h3>Belum ada catatan</h3>
                        <p>Catatan pertamamu bisa dimulai dari hal yang kamu pelajari hari ini.</p>
                    </div>
                <?php else: ?>
                    <div class="notes-list">
                        <?php $__currentLoopData = $catatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <article class="note-entry">
                                <p class="note-date"><?php echo e(\Illuminate\Support\Carbon::parse($note['created_at'])->locale('id')->translatedFormat('d F Y')); ?></p>
                                <h3><?php echo e($note['judul']); ?></h3>
                                <p class="note-body"><?php echo nl2br(e($note['isi'])); ?></p>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\XI\School Projects\BukuCatatan\catatan-web\resources\views\dashboard.blade.php ENDPATH**/ ?>