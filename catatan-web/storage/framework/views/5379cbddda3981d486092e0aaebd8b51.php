<?php if(session('status')): ?>
    <p class="notice notice-success" role="status"><?php echo e(session('status')); ?></p>
<?php endif; ?>
<?php if(session('error')): ?>
    <p class="notice notice-error" role="alert"><?php echo e(session('error')); ?></p>
<?php endif; ?>
<?php /**PATH D:\laragon\www\XI\School Projects\BukuCatatan\catatan-web\resources\views\partials\messages.blade.php ENDPATH**/ ?>