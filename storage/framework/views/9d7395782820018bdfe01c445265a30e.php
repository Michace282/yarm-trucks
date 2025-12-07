 <link rel="shortcut icon" href="/img/icon/ca-fav-3.svg">

<?php if(isset($data)): ?>
    <script>
        window.filamentData = <?php echo \Illuminate\Support\Js::from($data)->toHtml() ?>
    </script>
<?php endif; ?>

<?php $__currentLoopData = $assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if(! $asset->isLoadedOnRequest()): ?>
        <?php echo e($asset->getHtml()); ?>

    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<style>
    :root {
        <?php $__currentLoopData = $cssVariables ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cssVariableName => $cssVariableValue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> --<?php echo e($cssVariableName); ?>:<?php echo e($cssVariableValue); ?>; <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    }
    main.fi-main.mx-auto.h-full.w-full.px-4.md\:px-6.lg\:px-8.max-w-7xl {
    max-width: 100%;
}
.fi-link-icon {
    width: 1.5rem;
    height: 1.5rem;
}

aside.fi-sidebar {
    width: 6%;
}
aside.fi-sidebar:hover {
    width: unset;
}
</style>

<script>
document.addEventListener('notify-password-reset-sent', function (event) {
    const email = event.detail.email;

    window.filament.notifications.notify({
        title: 'Письмо отправлено',
        body: `На ваш email <b>${email}</b> отправлена ссылка для смены пароля.`,
        status: 'success',
        timeout: 8000,
    });
});
</script>

<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/vendor/filament/assets.blade.php ENDPATH**/ ?>