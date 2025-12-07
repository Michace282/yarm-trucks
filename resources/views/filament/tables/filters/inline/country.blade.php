<select class="form-select form-select-sm"
        onchange="window.location='?country='+this.value">
    <option value="">Страна</option>
    @foreach($countries as $c)
        <option value="{{ $c }}" @selected(request('country')==$c)>{{ $c }}</option>
    @endforeach
</select>
