@extends('layouts.app')
@section('title', 'Регистрация — Учусь.РФ')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h2 class="text-center mb-4">Регистрация</h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Логин <small class="text-muted">(латиница и цифры, мин. 6 символов)</small></label>
                    <input type="text" name="login" class="form-control" required minlength="6" pattern="[A-Za-z0-9]{6,}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Пароль <small class="text-muted">(мин. 8 символов)</small></label>
                    <input type="password" name="password" class="form-control" required minlength="8">
                </div>
                <div class="mb-3">
                    <label class="form-label">ФИО</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Телефон</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <button class="btn btn-brand w-100">Зарегистрироваться</button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}">Уже есть аккаунт? Войти</a>
            </div>
        </div>
    </div>
</div>
@endsection