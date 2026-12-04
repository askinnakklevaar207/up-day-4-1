@extends('layouts.app')
@section('title', 'Оформление заявки')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card p-4">
            <h2 class="mb-4">Оформление заявки на курс</h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('application.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Выберите курс</label>
                    <select name="course_id" class="form-select" required>
                        <option value="">-- Выберите --</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">
                                {{ $c->title }} ({{ $c->type }}, {{ $c->duration_hours }} ч., {{ $c->price }} ₽)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Дата начала обучения</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Способ оплаты</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="">-- Выберите --</option>
                        <option>Банковская карта</option>
                        <option>СБП</option>
                        <option>Безналичный расчет</option>
                    </select>
                </div>
                <button class="btn btn-brand w-100">Отправить заявку</button>
            </form>
        </div>
    </div>
</div>
@endsection