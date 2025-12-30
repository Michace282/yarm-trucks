<?php
    $record = $getRecord();
?>

<?php
    /** @var \App\Models\Cargo|null $record */
    $cargo = $record;

    if (! $cargo) {
        return;
    }

    $isOwner  = auth()->id() === $cargo->user_id;
    $isBooked = $cargo->cargo_status === \App\Enums\CargoStatusEnum::BOOKED;

    if (! $isOwner || ! $isBooked) {
        return;
    }
?>

<span
    class="inline-flex items-center justify-center cursor-pointer text-orange-500 animate-pulse"
    title="Перевозчик предлагает машину"
     onclick="openBookedCargoModal(<?php echo e($cargo->id); ?>)"
>
    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-hand-raised'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
</span>
<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/filament/tables/columns/booked-notice.blade.php ENDPATH**/ ?>