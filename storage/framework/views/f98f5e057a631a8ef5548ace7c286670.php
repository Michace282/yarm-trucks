<!DOCTYPE html>
<html lang="en" <?php echo $__env->yieldContent('html-attributes'); ?>>

<head>
    <?php echo $__env->make('layouts.partials.title-meta', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!--===== CSS LINK =======-->
    <?php echo app('Illuminate\Foundation\Vite')([
    'node_modules/bootstrap/dist/css/bootstrap.min.css',
    'resources/css/all.css',
    'node_modules/magnific-popup/dist/magnific-popup.css',
    'node_modules/slick-slider/slick/slick.css',
    'node_modules/slick-slider/slick/slick-theme.css',
    'resources/css/nice-select.css',
    'resources/css/typography.css',
    'node_modules/aos/dist/aos.css',
    'resources/css/style.css',
    'resources/css/responsive.css'
    ]); ?>

    <?php echo $__env->yieldContent('css'); ?>

</head>

<body <?php echo $__env->yieldContent('body-attributes'); ?>>


    <?php echo $__env->make('layouts.partials.loader', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldContent('header'); ?>

    <div class="container">

        
        <?php $__currentLoopData = ['success', 'info', 'warning', 'danger']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(session()->has($type)): ?>
        <div class="alert alert-<?php echo e($type); ?> alert-dismissible fade show" role="alert">
            <?php echo e(session($type)); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Ошибка!</strong>
            <ul class="mb-0 mt-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

    </div>
    <style>
        .alert {
            position: fixed;
            top: 0;
            right: 0;
            z-index: 9991;
        }
        input[type=text], input[type=email], input[type=tel], input[type=number], input[type=password], input[type=url], select, textarea {
    text-transform: none;}
    </style>

    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->yieldContent('scripts'); ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/main.js']); ?>
</body>

</html>
<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/layouts/base.blade.php ENDPATH**/ ?>