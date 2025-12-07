@extends('layouts.base')


@section('header')
@include('layouts.partials.header.navbar')
@include('layouts.partials.header.mobile-nav')
@endsection

@section('content')
<main>
  @section('title','Регистрация')
  <div style="margin-top:100px" class="row justify-content-center ca-con-rep-form cream-bg-3 text-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header fw-bold">Регистрация</div>
        <div class="card-body ca-cmt-from">
          <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div  class="row">
              <div class="col-lg-6 mb-20">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
              </div>

              <div class="col-lg-6 mb-20">
                <label class="form-label">Тип организации</label>
                <select name="org_type" class="form-select" required>
                  <option value="">Выберите...</option>
                  <option value="shipper" @selected(old('org_type')==='shipper')>Отправитель грузов</option>
                  <option value="carrier" @selected(old('org_type')==='carrier')>Перевозчик</option>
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
                  @foreach($countries as $c)
                  <option value="{{ $c }}" @selected(old('country')===$c)>{{ $c }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <button class="ca-btn-primary ca-btn-primary-3 theme-bg-3 text-white br-50">Зарегистрироваться</button>
          </form>
        </div>
        <div class="card-footer text-center">
          Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
        </div>
      </div>
    </div>
  </div>
</main>
<button id="topBtn3"><i class="fa-solid fa-arrow-up"></i></button>

@include('layouts.partials.footer')
@endsection
