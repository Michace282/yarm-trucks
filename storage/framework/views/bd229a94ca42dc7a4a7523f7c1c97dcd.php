<!-- Header Area Start-->
<header class="header-area-3 stiky">
    <div class="container header-3">
        <div class="row align-items-center">
            <div class="col-xl-3 col-lg col-md-6 col-6">
                <!-- ca-logo -->
                <div class="ca-logo">
                    <a href="<?php echo e(route('any', 'index')); ?>"><img src="/img/logo/ca-logo3.1.png" alt=""></a>
                </div>
            </div>
            <div class="col-xl-5 col-lg-6 d-none d-lg-block">
                <!-- ca-main-menu -->
                <div class="ca-main-menu-3">
                    <nav class="ca-mobile-menu-active-3">
                        <ul>
                            <li>
                                <a href="#">Home <span><i class="fa-solid fa-angle-down"></i></span></a>
                                <ul class="sub-menu">
                                    <li><a href="<?php echo e(route('any', 'index')); ?>">Home 01</a></li>
                                    <li><a href="<?php echo e(route('second', ['demo', 'index-02'])); ?>">Home 02</a></li>
                                    <li><a href="<?php echo e(route('second', ['demo', 'index-03'])); ?>">Home 03</a></li>
                                    <li><a href="<?php echo e(route('second', ['demo', 'index-04'])); ?>">Home 04</a></li>
                                </ul>
                            </li>
                            <li><a href="<?php echo e(route('second', ['pages', 'about'])); ?>">About Us</a></li>
                            <li>
                                <a href="#">Service <span><i class="fa-solid fa-angle-down"></i></span></a>
                                <ul class="sub-menu">
                                    <li><a href="<?php echo e(route('second', ['services', 'service'])); ?>">Service</a></li>
                                    <li><a href="<?php echo e(route('second', ['services', 'left'])); ?>">Service Left</a></li>
                                    <li><a href="<?php echo e(route('second', ['services', 'right'])); ?>">Service Right</a></li>
                                    <li><a href="<?php echo e(route('second', ['services', 'single'])); ?>">Service Single</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#">Pages <span><i class="fa-solid fa-angle-down"></i></span></a>
                                <ul class="sub-menu">
                                    <li><a href="<?php echo e(route('second', ['pages', 'team'])); ?>">Team</a></li>
                                    <li><a href="<?php echo e(route('second', ['pages', 'testimonial'])); ?>">Testimonial</a></li>
                                    <li><a href="<?php echo e(route('second', ['pages', 'faq'])); ?>">Faq</a></li>
                                    <li><a href="<?php echo e(route('second', ['pages', 'pricing'])); ?>">Pricing Plan</a></li>
                                    <li><a href="<?php echo e(route('second', ['pages', 'contact'])); ?>">Contact</a></li>
                                    <li><a href="<?php echo e(route('second', ['pages', '404'])); ?>">404</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#">Blog <span><i class="fa-solid fa-angle-down"></i></span></a>
                                <ul class="sub-menu">
                                    <li><a href="<?php echo e(route('second', ['blogs', 'blog'])); ?>">Blog</a></li>
                                    <li><a href="<?php echo e(route('second', ['blogs', 'left'])); ?>">Blog Left</a></li>
                                    <li><a href="<?php echo e(route('second', ['blogs', 'right'])); ?>">Blog Right</a></li>
                                    <li><a href="<?php echo e(route('second', ['blogs', 'single'])); ?>">Blog Single</a></li>
                                </ul>
                            </li>
                            <!--<li>
                                <a href="#">Projects <span><i class="fa-solid fa-angle-down"></i></span></a>
                                <ul class="sub-menu">
                                    <li><a href="<?php echo e(route('second', ['project', 'projects'])); ?>">Project</a></li>
                                    <li><a href="<?php echo e(route('second', ['project', 'left'])); ?>">Project Left</a></li>
                                    <li><a href="<?php echo e(route('second', ['project', 'right'])); ?>">Project Right</a></li>
                                    <li><a href="<?php echo e(route('second', ['project', 'single'])); ?>">Project Single</a></li>
                                </ul>
                            </li>-->
                        </ul>
                    </nav>
                </div>
            </div>
            <div class="col-xl-4 col-lg col-md-7 col-7">
                <!-- ca-btn -->
                <div class="ca-btn-header d-none d-lg-block text-end">
                    <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->hasRole('admin')): ?>
                    <a href="<?php echo e(route('filament.admin.pages.workspace')); ?>" class="ca-btn-primary-3 theme-bg-3 text-white br-50">
                      Админ <span class="ms-1">&rsaquo;</span>
                  </a>
                  <?php else: ?>
                   <a href="<?php echo e(route('filament.admin.pages.workspace')); ?>" class="ca-btn-primary-3 theme-bg-3 text-white br-50">
                      Личный кабинет <?php echo e(auth()->user()->name ?? auth()->user()->email); ?><span class="ms-1">&rsaquo;</span>

                  </a>
                  <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline">
                      <?php echo csrf_field(); ?>
                      <button class="ca-btn-primary-3 theme-bg-3 text-white br-50" type="submit">
                        Выйти <span class="ms-1">&rsaquo;</span>
                    </button>
                </form>
                <span class="ms-2 text-muted"></span>
                <?php endif; ?>
                <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="ca-btn-primary-3 theme-bg-3 text-white br-50">Войти</a>
                <a href="<?php echo e(route('register.show')); ?>" class="ca-btn-primary-3 theme-bg-3 text-white br-50">Регистрация</a>
                <?php endif; ?>
            </div>
            <div class="ca-header-action-item d-lg-none text-end">
                <button type="button" class="ca-offcanvas-toogle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="16" viewBox="0 0 30 16">
                        <rect x="10" width="20" height="2" fill="currentColor"></rect>
                        <rect x="5" y="7" width="25" height="2" fill="currentColor"></rect>
                        <rect x="10" y="14" width="20" height="2" fill="currentColor"></rect>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
</header>
<!-- Header area end -->
<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/layouts/partials/header/navbar.blade.php ENDPATH**/ ?>