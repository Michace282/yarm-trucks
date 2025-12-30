<select class="form-select form-select-sm"
        onchange="window.location='?org_type='+this.value">
    <option value="">Тип организации</option>
    <option value="shipper" <?php if(request('org_type')=='shipper'): echo 'selected'; endif; ?>>Отправитель грузов</option>
    <option value="carrier" <?php if(request('org_type')=='carrier'): echo 'selected'; endif; ?>>Перевозчик</option>
</select>
<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/filament/tables/filters/inline/org_type.blade.php ENDPATH**/ ?>