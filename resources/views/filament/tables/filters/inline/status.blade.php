<select class="form-select form-select-sm"
        onchange="window.location='?status='+this.value">
    <option value="">Статус</option>
    <option value="active" @selected(request('status')=='active')>Активен</option>
    <option value="deactivated" @selected(request('status')=='deactivated')>Деактивирован</option>
</select>
