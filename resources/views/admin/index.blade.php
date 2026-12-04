@extends('layouts.app')
@section('title', 'Админ-панель')
@section('content')
<h1 class="mb-4">Панель администратора — все заявки</h1>

<div class="card p-4">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th><th>Пользователь</th><th>Курс</th>
                <th>Дата старта</th><th>Оплата</th><th>Статус</th><th>Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach($applications as $a)
            <tr>
                <td>{{ $a->id }}</td>
                <td>{{ $a->user->full_name }}<br><small class="text-muted">{{ $a->user->login }}</small></td>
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
                <td>
                    <form method="POST" action="{{ route('admin.application.update', $a) }}" class="d-flex gap-1">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select form-select-sm" style="width:auto">
                            <option {{ $a->status === 'Новая' ? 'selected' : '' }}>Новая</option>
                            <option {{ $a->status === 'Идет обучение' ? 'selected' : '' }}>Идет обучение</option>
                            <option {{ $a->status === 'Обучение завершено' ? 'selected' : '' }}>Обучение завершено</option>
                        </select>
                        <button class="btn btn-sm btn-brand">Сохранить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection