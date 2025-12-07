@extends('layouts.base')
@section('title','Сброс пароля')

@section('header')
    @include('layouts.partials.header.navbar')
    @include('layouts.partials.header.mobile-nav')
@endsection

@section('content')
<main>
    <div style="margin-top:100px" class="row justify-content-center ca-con-rep-form cream-bg-3 text-center">
        <div class="col-md-5">
            <div class="card shadow-sm">

                <div class="card-header fw-bold">
                    Установка нового пароля
                </div>

                <div class="card-body ca-cmt-from">

                    {{-- Сообщения --}}
                    @if (session('status'))
                        <div class="alert alert-success mb-3">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- Ошибки --}}
                    @if ($errors->any())
                        <div class="alert alert-danger mb-3">
                            <ul class="mb-0 text-start" style="font-size:14px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        {{-- токен восстановления --}}
                        <input type="hidden" name="token" value="{{ $token }}">
                        <input type="hidden" name="email" value="{{ $email }}">

                        <div class="mb-20 text-start">
                            <label class="form-label">Новый пароль</label>
                            <input type="password"
                                   class="form-control"
                                   name="password"
                                   placeholder="Введите новый пароль"
                                   required>
                        </div>

                        <div class="mb-20 text-start">
                            <label class="form-label">Повторите пароль</label>
                            <input type="password"
                                   class="form-control"
                                   name="password_confirmation"
                                   placeholder="Повторите новый пароль"
                                   required>
                        </div>

                        <button class="ca-btn-primary ca-btn-primary-3 theme-bg-3 text-white br-50 w-100">
                            Сохранить пароль
                        </button>
                    </form>

                </div>

                <div class="card-footer text-center">
                    <a href="{{ route('login') }}">Вернуться к входу</a>
                </div>

            </div>
        </div>
    </div>
</main>

<button id="topBtn3"><i class="fa-solid fa-arrow-up"></i></button>

@include('layouts.partials.footer')
@endsection
