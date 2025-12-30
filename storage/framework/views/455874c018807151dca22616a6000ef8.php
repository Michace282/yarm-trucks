<!-- Header Area Start-->
<header class="header-area-3 header-area-4 stiky">
    <div class="container header-4">
        <div class="row align-items-center">
            <div class="col-xl-3 col-lg col-md-6 col-6">
                <!-- ca-logo -->
                <div class="ca-logo">
                    <a href="<?php echo e(route('second', ['demo', 'index-04'])); ?>"><img src="/img/logo/ca-logo4.1.png" alt=""></a>
                </div>
            </div>
            <div class="col-xl-6 col-lg-7 d-none d-lg-block">
                <!-- ca-main-menu -->
                <div class="ca-main-menu-4">
                    <nav class="ca-mobile-menu-active-4">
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
                                    <li><a href="<?php echo e(route('second', ['pages', 'contact'])); ?>">Contact Us</a></li>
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
                            <li>
                                <a href="#">Project <span><i class="fa-solid fa-angle-down"></i></span></a>
                                <ul class="sub-menu">
                                    <li><a href="<?php echo e(route('second', ['project', 'projects'])); ?>">Project</a></li>
                                    <li><a href="<?php echo e(route('second', ['project', 'left'])); ?>">Project Left</a></li>
                                    <li><a href="<?php echo e(route('second', ['project', 'right'])); ?>">Project Right</a></li>
                                    <li><a href="<?php echo e(route('second', ['project', 'single'])); ?>">Project Single</a></li>
                                </ul>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
            <div class="col-xl-3 col-lg col-md-6 col-6">
                <!-- ca-btn -->
                <div class="ca-btn-header d-none d-lg-block text-end">
                    <a href="<?php echo e(route('second', ['pages', 'contact'])); ?>" class="ca-btn-primary ca-btn-primary-4 theme-bg-4 text-white br-50">Track Shipment <span><i class="fa-solid fa-arrow-right"></i></span></a>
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
<!-- Header Area End-->

<!-- offcanvas start -->
<div class="ca-offcanvas w-bg">
    <div class="ca-offcanvas-wrapper">
        <div class="ca-offcanvas-header d-flex justify-content-between align-items-center mb-40">
            <div class="ca-offcanvas-logo">
                <a href="#"><img src="/img/logo/ca-logo4.2.png" alt=""></a>
            </div>
            <div class="ca-offcanvas-close">
                <button class="ca-offcanvas-close-toggle"><i class="fal fa-times"></i></button>
            </div>
        </div>
        <div class="ca-offcanvas-menu-4 mb-40">
            <nav>
            </nav>
        </div>
        <div class="ca-offcanvas-contact mb-40">
            <a href="#" class="ca-btn-primary ca-btn-primary-4 theme-bg-4 text-white br-50">Get A Quote <span><i class="fa-solid fa-arrow-right"></i></span></a>
        </div>
        <div class="ca-offcanvas-contact-info mb-40">
            <h3 class="ca-offcanvas-sm-title">Contact Info</h3>
            <!-- single item -->
            <div class="ca-sm-single-item-4 ca-sm-single-item-41 mb-20">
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
            <div class="ca-sm-single-item-4 ca-sm-single-item-41 mb-20">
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
            <div class="ca-sm-single-item-4 ca-sm-single-item-41 mb-20">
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
            <div class="ca-footer-social ca-footer-social-4">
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
<?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/layouts/partials/header/navbar4.blade.php ENDPATH**/ ?>