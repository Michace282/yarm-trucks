<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cargon-{{ isset($title) ? $title : '' }}</title>
<!-- fav icon -->
@if(isset($logo2))
    <link rel="shortcut icon" href="/img/icon/ca-fav2.svg">
@elseif (isset($logo1))
    <link rel="shortcut icon" href="/img/icon/ca-fav1.svg">
@elseif (isset($logo4))
    <link rel="shortcut icon" href="/img/icon/ca-fac4.svg">
@else
    <link rel="shortcut icon" href="/img/icon/ca-fav-3.svg">
@endif
