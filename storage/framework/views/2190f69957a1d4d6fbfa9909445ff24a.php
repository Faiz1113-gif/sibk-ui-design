

<?php $__env->startSection('title','Reset Password'); ?>
<?php $__env->startSection('subtitle','Masukkan password baru'); ?>

<?php $__env->startSection('content'); ?>

<?php if(session('error')): ?>
<div class="alert-error">
    <?php echo e(session('error')); ?>

</div>
<?php endif; ?>

<?php if($errors->any()): ?>
<div class="alert-error">
    <?php echo e($errors->first()); ?>

</div>
<?php endif; ?>

<p style="margin-bottom:15px; font-size:14px;">
Reset password untuk: <b><?php echo e(session('reset_email')); ?></b>
</p>

<form method="POST" action="<?php echo e(route('password.update')); ?>">
<?php echo csrf_field(); ?>

<div class="form-group">
    <input type="password" id="reset_password" name="password" placeholder="Password Baru" required>

    <span class="eye" onclick="togglePassword('reset_password', this)">
        <?php echo $__env->make('auth.partials.eye', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </span>
</div>

<div class="form-group">
    <input type="password" id="reset_confirm" name="password_confirmation" placeholder="Konfirmasi Password" required>

    <span class="eye" onclick="togglePassword('reset_confirm', this)">
        <?php echo $__env->make('auth.partials.eye', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </span>
</div>

<button type="submit">Reset Password</button>

</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-bk\resources\views/auth/reset-password.blade.php ENDPATH**/ ?>