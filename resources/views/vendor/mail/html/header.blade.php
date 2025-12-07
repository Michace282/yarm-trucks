@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img style="    object-fit: contain;" src="https://yarm.su/img/logo/ca-logo3.1.png" class="logo" alt="Yarm Logo">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
