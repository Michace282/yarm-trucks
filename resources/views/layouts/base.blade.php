<!DOCTYPE html>
<html lang="en" @yield('html-attributes')>

<head>
    @include('layouts.partials.title-meta')

    <!--===== CSS LINK =======-->
    @vite([
    'node_modules/bootstrap/dist/css/bootstrap.min.css',
    'resources/css/all.css',
    'node_modules/magnific-popup/dist/magnific-popup.css',
    'node_modules/slick-slider/slick/slick.css',
    'node_modules/slick-slider/slick/slick-theme.css',
    'resources/css/nice-select.css',
    'resources/css/typography.css',
    'node_modules/aos/dist/aos.css',
    'resources/css/style.css',
    'resources/css/responsive.css'
    ])

    @yield('css')

</head>

<body @yield('body-attributes')>


    @include('layouts.partials.loader')

    @yield('header')

    <div class="container">

        {{-- ✅ Успешные и информационные сообщения --}}
        @foreach (['success', 'info', 'warning', 'danger'] as $type)
        @if (session()->has($type))
        <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
            {{ session($type) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        @endforeach

        {{-- ⚠️ Ошибки валидации (или системные ошибки) --}}
        @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Ошибка!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

    </div>
    <style>
        .alert {
            position: fixed;
            top: 0;
            right: 0;
            z-index: 9991;
        }
        input[type=text], input[type=email], input[type=tel], input[type=number], input[type=password], input[type=url], select, textarea {
    text-transform: none;}
    </style>

    @yield('content')

    @yield('scripts')

    @vite(['resources/js/main.js'])
</body>

</html>
