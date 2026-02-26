

<?php $__env->startSection('title','Forgot Password'); ?>
<?php $__env->startSection('subtitle','Masukkan email anda'); ?>

<?php $__env->startSection('content'); ?>

<form method="POST" action="<?php echo e(route('password.email')); ?>">
<?php echo csrf_field(); ?>

<div class="form-group">
    <input type="email" name="email" placeholder="Email" required>
</div>

<button type="submit">Kirim Link Reset</button>

</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-bk\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>