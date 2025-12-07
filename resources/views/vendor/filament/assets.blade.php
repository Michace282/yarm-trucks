 <link rel="shortcut icon" href="/img/icon/ca-fav-3.svg">

@if (isset($data))
    <script>
        window.filamentData = @js($data)
    </script>
@endif

@foreach ($assets as $asset)
    @if (! $asset->isLoadedOnRequest())
        {{ $asset->getHtml() }}
    @endif
@endforeach

<style>
    :root {
        @foreach ($cssVariables ?? [] as $cssVariableName => $cssVariableValue) --{{ $cssVariableName }}:{{ $cssVariableValue }}; @endforeach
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

