

<?php $__env->startSection('title','Login'); ?>
<?php $__env->startSection('subtitle','Masuk ke akun anda'); ?>

<?php $__env->startSection('content'); ?>

<form method="POST" action="<?php echo e(route('login.post')); ?>">
<?php echo csrf_field(); ?>

<div class="form-group">
    <input type="email" name="email" placeholder="Email" required>
</div>

<div class="form-group">
    <input type="password" id="login_password" name="password" placeholder="Password" required>

    <span class="eye" onclick="togglePassword('login_password', this)">
        <?php echo $__env->make('auth.partials.eye', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </span>
</div>

<!-- LUPA PASSWORD -->
<div style="text-align:right; margin-bottom:15px;">
    <a href="<?php echo e(route('password.request')); ?>" style="font-size:14px;">
        Lupa password?
    </a>
</div>

<button type="submit">Login</button>

<!-- REGISTER -->
<div style="text-align:center; margin-top:20px;">
    <span style="font-size:14px;">Belum punya akun?</span>
    <a href="<?php echo e(route('register')); ?>" style="font-weight:600;">
        Daftar disini
    </a>
</div>

</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-bk\resources\views/auth/login.blade.php ENDPATH**/ ?>