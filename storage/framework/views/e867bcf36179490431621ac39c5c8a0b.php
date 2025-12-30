
<?php $__env->startSection('title','Авторизация'); ?>

<?php $__env->startSection('header'); ?>
<?php echo $__env->make('layouts.partials.header.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('layouts.partials.header.mobile-nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<main>
  <div style="margin-top:100px" class="row justify-content-center ca-con-rep-form cream-bg-3 text-center">
    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-header fw-bold">Вход</div>
        <div class="card-body ca-cmt-from">
          <form method="POST" action="<?php echo e(route('login.attempt')); ?>">
            <?php echo csrf_field(); ?>
            <div  class="row">
              <div class="col-lg-6 mb-20">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control" required autofocus>
              </div>
              <div class="col-lg-6 mb-20">
                <label class="form-label">Пароль</label>
                <input type="password" name="password" class="form-control" required>
              </div>
            </div>
            <div class="form-check mb-3 ca-radion-btn">
              <input class="form-check-input" type="radio" name="remember" id="remember">
              <label class="form-check-label" for="remember">Запомнить меня</label>
            </div>
            <button class="ca-btn-primary ca-btn-primary-3 theme-bg-3 text-white br-50">Войти</button>
          </form>
        </div>
        <div class="card-footer text-center">
          Нет аккаунта? <a href="<?php echo e(route('register.show')); ?>">Регистрация</a>
        </div>
      </div>
    </div>
  </div>
</main>
<button id="topBtn3"><i class="fa-solid fa-arrow-up"></i></button>

<?php echo $__env->make('layouts.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/auth/login.blade.php ENDPATH**/ ?>