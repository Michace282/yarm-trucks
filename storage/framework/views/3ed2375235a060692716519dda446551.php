<select class="form-select form-select-sm"
        onchange="window.location='?status='+this.value">
    <option value="">Статус</option>
    <option value="active" <?php if(request('status')=='active'): echo 'selected'; endif; ?>>Активен</option>
    <option value="deactivated" <?php if(request('status')=='deactivated'): echo 'selected'; endif; ?>>Деактивирован</option>
</select>
<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/filament/tables/filters/inline/status.blade.php ENDPATH**/ ?>