
<?php if (isset($component)) { $__componentOriginal02a29658815a9cbd98fa390bbfad4faa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal02a29658815a9cbd98fa390bbfad4faa = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-panels::components.layout.simple','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-panels::layout.simple'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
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
        'resources/css/responsive.css',
    ]); ?>

    <?php echo \Filament\Support\Facades\FilamentAsset::renderStyles() ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/main.js']); ?>
<?php echo \Filament\Support\Facades\FilamentAsset::renderScripts() ?>
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <style>.header-area-3 {
    position: absolute;
    width: 100%;
    top: 0;
    left: 0;
}</style>
    
    <?php echo $__env->make('layouts.partials.header.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('layouts.partials.header.mobile-nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php echo e($slot); ?>


 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal02a29658815a9cbd98fa390bbfad4faa)): ?>
<?php $attributes = $__attributesOriginal02a29658815a9cbd98fa390bbfad4faa; ?>
<?php unset($__attributesOriginal02a29658815a9cbd98fa390bbfad4faa); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal02a29658815a9cbd98fa390bbfad4faa)): ?>
<?php $component = $__componentOriginal02a29658815a9cbd98fa390bbfad4faa; ?>
<?php unset($__componentOriginal02a29658815a9cbd98fa390bbfad4faa); ?>
<?php endif; ?>
<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/filament/auth-layout.blade.php ENDPATH**/ ?>