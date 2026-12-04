@extends('layouts.app')
@section('title', 'Личный кабинет')
@section('content')
<h1 class="mb-4">Личный кабинет — {{ auth()->user()->full_name }}</h1>

<div class="row">
    <div class="col-lg-8">
        <div class="card p-4 mb-4">
            <h3>Мои заявки</h3>
            @if($applications->isEmpty())
                <p class="text-muted">Заявок пока нет.</p>
            @else
                <table class="table">
                    <thead>
                        <tr><th>Курс</th><th>Дата старта</th><th>Оплата</th><th>Статус</th></tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $a)
                        <tr>
                            <td>{{ $a->course->title }}</td>
                            <td>{{ $a->start_date->format('d.m.Y') }}</td>
                            <td>{{ $a->payment_method }}</td>
                            <td>
                                <span class="badge
                                    @if($a->status === 'Новая') bg-primary
                                    @elseif($a->status === 'Идет обучение') bg-warning text-dark
                                    @else bg-success @endif">
                                    {{ $a->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
            <a href="{{ route('application.create') }}" class="btn btn-brand">Подать новую заявку</a>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4">
            <h3>Оставить отзыв</h3>
            <form method="POST" action="{{ route('review.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Курс</label>
                    <select name="course_id" class="form-select" required>
                        @foreach($applications as $a)
                            <option value="{{ $a->course_id }}">{{ $a->course->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Оценка (1-5)</label>
                    <input type="number" name="rating" min="1" max="5" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Комментарий</label>
                    <textarea name="comment" class="form-control" rows="3"></textarea>
                </div>
                <button class="btn btn-brand w-100">Отправить отзыв</button>
            </form>
        </div>

        @if($reviews->isNotEmpty())
        <div class="card p-4 mt-3">
            <h3>Мои отзывы</h3>
            @foreach($reviews as $r)
                <div class="border-bottom py-2">
                    <strong>{{ $r->course->title }}</strong> — {{ $r->rating }}/5
                    @if($r->comment)<p class="mb-0 small">{{ $r->comment }}</p>@endif
                </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection