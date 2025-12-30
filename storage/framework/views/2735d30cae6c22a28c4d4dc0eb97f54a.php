


<?php $__env->startSection('header'); ?>
<?php echo $__env->make('layouts.partials.header.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('layouts.partials.header.mobile-nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<main>
  <?php $__env->startSection('title','Регистрация'); ?>
  <div style="margin-top:100px" class="row justify-content-center ca-con-rep-form cream-bg-3 text-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header fw-bold">Регистрация</div>
        <div class="card-body ca-cmt-from">
          <form method="POST" action="<?php echo e(route('register.store')); ?>">
            <?php echo csrf_field(); ?>
            <div  class="row">
              <div class="col-lg-6 mb-20">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required value="<?php echo e(old('email')); ?>">
              </div>

              <div class="col-lg-6 mb-20">
                <label class="form-label">Тип организации</label>
                <select name="org_type" class="form-select" required>
                  <option value="">Выберите...</option>
                  <option value="shipper" <?php if(old('org_type')==='shipper'): echo 'selected'; endif; ?>>Отправитель грузов</option>
                  <option value="carrier" <?php if(old('org_type')==='carrier'): echo 'selected'; endif; ?>>Перевозчик</option>
                </select>
              </div>


              <div class="col-lg-6 mb-20">
                <label class="form-label">Пароль</label>
                <input type="password" name="password" class="form-control" required>
              </div>

              <div class="col-lg-6 mb-20">
                <label class="form-label">Подтверждение пароля</label>
                <input type="password" name="password_confirmation" class="form-control" required>
              </div>

              
              <div class="col-lg-6 mb-20">
                <label class="form-label">Страна</label>
                <select name="country" class="form-select" required>
                  <option value="">Выберите...</option>
                  <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($c); ?>" <?php if(old('country')===$c): echo 'selected'; endif; ?>><?php echo e($c); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>

            <button class="ca-btn-primary ca-btn-primary-3 theme-bg-3 text-white br-50">Зарегистрироваться</button>
          </form>
        </div>
        <div class="card-footer text-center">
          Уже есть аккаунт? <a href="<?php echo e(route('login')); ?>">Войти</a>
        </div>
      </div>
    </div>
  </div>
</main>
<button id="topBtn3"><i class="fa-solid fa-arrow-up"></i></button>

<?php echo $__env->make('layouts.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/u3286884/data/www/yarm.su/resources/views/auth/register.blade.php ENDPATH**/ ?>