

<?php $__env->startSection('title','Register'); ?>
<?php $__env->startSection('subtitle','Buat akun baru'); ?>

<?php $__env->startSection('content'); ?>

<form method="POST" action="<?php echo e(route('register')); ?>">
<?php echo csrf_field(); ?>

<div class="form-group">
    <input type="text" name="name" placeholder="Nama" required>
</div>

<div class="form-group">
    <input type="email" name="email" placeholder="Email" required>
</div>

<div class="form-group">
    <input type="password" id="register_password" name="password" placeholder="Password" required>
    <span class="eye" onclick="togglePassword('register_password', this)">
        <?php echo $__env->make('auth.partials.eye', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </span>
</div>

<div class="form-group">
    <input type="password" id="register_confirm" name="password_confirmation" placeholder="Konfirmasi Password" required>
    <span class="eye" onclick="togglePassword('register_confirm', this)">
        <?php echo $__env->make('auth.partials.eye', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </span>
</div>

<button type="submit">Register</button>

</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-bk\resources\views/auth/register.blade.php ENDPATH**/ ?>