<select class="form-select form-select-sm"
        onchange="window.location='?country='+this.value">
    <option value="">Страна</option>
    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($c); ?>" <?php if(request('country')==$c): echo 'selected'; endif; ?>><?php echo e($c); ?></option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
</select>
<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/filament/tables/filters/inline/country.blade.php ENDPATH**/ ?>