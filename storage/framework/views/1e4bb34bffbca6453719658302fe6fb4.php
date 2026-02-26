<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?></title>

    <!-- CSS TANPA VITE -->
    <link rel="stylesheet" href="<?php echo e(asset('css/auth.css')); ?>">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="bubble"></div>
<div class="bubble"></div>
<div class="bubble"></div>

<div class="container">

    <div class="left">
        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo">
    </div>

    <div class="right">
        <h2><?php echo $__env->yieldContent('title'); ?></h2>
        <small><?php echo $__env->yieldContent('subtitle'); ?></small>

        <!-- ALERT -->
        <?php if(session('error')): ?>
            <div class="alert alert-error">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-error">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>

    </div>

</div>

<!-- JS DI BAWAH BIAR CEPAT LOAD -->
<script src="<?php echo e(asset('js/auth.js')); ?>"></script>

</body>
</html><?php /**PATH C:\xampp\htdocs\sistem-bk\resources\views/layouts/auth.blade.php ENDPATH**/ ?>