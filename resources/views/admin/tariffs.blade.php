@extends('layouts.app')

@section('content')
    <h2>Тарифы</h2>

    <table class="table">
        <thead>
            <tr><th>ID</th><th>Класс</th><th>Цена за км</th><th>Цена за минуту</th><th>Действия</th></tr>
        </thead>
        <tbody>
        @foreach($tariffs as $tariff)
            <tr>
                <td>{{ $tariff->id }}</td>
                <td>{{ $tariff->class }}</td>
                <td>{{ $tariff->price_per_km }}</td>
                <td>{{ $tariff->price_per_min }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.tariffs.update', $tariff) }}" class="d-inline">
                        @csrf
                        <input type="text" name="class" value="{{ $tariff->class }}" class="form-control d-inline w-auto" required>
                        <input type="number" step="0.01" name="price_per_km" value="{{ $tariff->price_per_km }}" class="form-control d-inline w-auto" required>
                        <input type="number" step="0.01" name="price_per_min" value="{{ $tariff->price_per_min }}" class="form-control d-inline w-auto" required>
                        <button class="btn btn-sm btn-warning">Сохранить</button>
                    </form>
                    <form method="POST" action="{{ route('admin.tariffs.delete', $tariff) }}" class="d-inline" onsubmit="return confirm('Удалить тариф?')">
                        @csrf
                        <button class="btn btn-sm btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <h4>Добавить тариф</h4>
    <form method="POST" action="{{ route('admin.tariffs.store') }}">
        @csrf
        <div class="mb-3">
            <label>Класс</label>
            <input type="text" name="class" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Цена за км</label>
            <input type="number" step="0.01" name="price_per_km" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Цена за минуту</label>
            <input type="number" step="0.01" name="price_per_min" class="form-control" required>
        </div>
        <button class="btn btn-primary">Добавить</button>
    </form>
@endsection
