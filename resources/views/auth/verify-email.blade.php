@extends('layouts.base')
@section('title','Подтверждение e-mail')

@section('header')
@include('layouts.partials.header.navbar')
@include('layouts.partials.header.mobile-nav')
@endsection

@section('content')
<main>
  <div style="margin-top:100px" class="row justify-content-center ca-con-rep-form cream-bg-3 text-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header fw-bold">Подтверждение e-mail</div>
        <div class="card-body ca-cmt-from">
          <p>Мы отправили вам письмо с ссылкой для активации. Проверьте почту.</p>
          <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="ca-btn-primary ca-btn-primary-3 theme-bg-3 text-white br-50">Отправить повторно</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<button id="topBtn3"><i class="fa-solid fa-arrow-up"></i></button>

@include('layouts.partials.footer')
@endsection
