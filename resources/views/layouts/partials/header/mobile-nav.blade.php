<!-- offcanvas start -->
<div class="ca-offcanvas w-bg">
    <div class="ca-offcanvas-wrapper">
        <div class="ca-offcanvas-header d-flex justify-content-between align-items-center mb-40">
            <div class="ca-offcanvas-logo">
                <a href="#"><img src="/img/logo/ca-logo3.1.png" alt=""></a>
            </div>
            <div class="ca-offcanvas-close">
                <button class="ca-offcanvas-close-toggle"><i class="fal fa-times"></i></button>
            </div>
        </div>
        <div class="ca-offcanvas-menu-3 mb-40">
            <nav>
            </nav>
        </div>
        <div class="ca-offcanvas-contact mb-40">
           @auth
           @if(auth()->user()->hasRole('admin'))
           <a href="{{ route('filament.admin.pages.workspace') }}" class="ca-btn-primary-3 theme-bg-3 text-white br-50">
            Админ <span class="ms-1">&rsaquo;</span>
        </a>
        @else
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="ca-btn-primary-3 theme-bg-3 text-white br-50" type="submit">
              Выйти <span class="ms-1">&rsaquo;</span>
          </button>
      </form>
      <div class="mt-2 text-muted">{{ auth()->user()->email }}</div>
      @endif
      @else
      <a href="{{ route('login') }}" class="ca-btn-primary-3 theme-bg-3 text-white br-50">Войти</a>
      <a href="{{ route('register.show') }}" class="ca-btn-primary-3 theme-bg-3 text-white br-50">Регистрация</a>
      @endauth
  </div>
  <div class="ca-offcanvas-contact-info mb-40">
    <h3 class="ca-offcanvas-sm-title">Contact Info</h3>
    <!-- single item -->
    <div class="ca-sm-single-item-4 ca-sm-single-item-1 mb-20">
        <div class="icon">
            <span>
                <i class="fa-solid fa-location-dot"></i>
            </span>
        </div>
        <div class="ca-sm-single-item-4-content">
            <p><a href="#">55 Street, 2nd block, 3rd Floor
            Melbourne, Australia</a></p>
        </div>
    </div>

    <!-- single item -->
    <div class="ca-sm-single-item-4 ca-sm-single-item-1 mb-20">
        <div class="icon">
            <span>
                <i class="fa-solid fa-phone"></i>
            </span>
        </div>
        <div class="ca-sm-single-item-4-content">
            <p><a href="tel:+0221234568806">+022 (123) 456 88 06</a></p>
        </div>
    </div>

    <!-- single item -->
    <div class="ca-sm-single-item-4 ca-sm-single-item-1 mb-20">
        <div class="icon">
            <span>
                <i class="fa-solid fa-envelope"></i>
            </span>
        </div>
        <div class="ca-sm-single-item-4-content">
            <p><a href="mailto:infocargon@gmail.com">infocargon@gmail.com</a></p>
        </div>
    </div>
</div>
<div class="ca-offcanvas-social mb-40">
    <h3 class="ca-offcanvas-sm-title">Follow Us</h3>
    <div class="ca-footer-social ca-footer-social-3">
        <ul>
            <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
            <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
            <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
            <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
        </ul>
    </div>
</div>
</div>
</div>
<div class="ca-offcanvas-overlay"></div>
<!-- offcanvas end -->
