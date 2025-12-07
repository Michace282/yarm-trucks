<select class="form-select form-select-sm"
        onchange="window.location='?org_type='+this.value">
    <option value="">Тип организации</option>
    <option value="shipper" @selected(request('org_type')=='shipper')>Отправитель грузов</option>
    <option value="carrier" @selected(request('org_type')=='carrier')>Перевозчик</option>
</select>
