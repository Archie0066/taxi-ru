@extends('layouts.app')

@section('content')
    <h2>Редактировать водителя</h2>

    <form method="POST" action="{{ route('admin.drivers.update', $driver) }}">
        @csrf
        <div class="mb-3">
            <label>Имя</label>
            <input type="text" name="name" class="form-control" value="{{ $driver->name }}" required>
        </div>
        <div class="mb-3">
            <label>Телефон</label>
            <input type="text" name="phone" class="form-control" value="{{ $driver->phone }}" required>
        </div>
        <div class="mb-3">
            <label>Стаж вождения (лет)</label>
            <input type="number" name="experience" class="form-control" value="{{ $driver->experience }}" required>
        </div>
        <div class="mb-3">
            <label>Статус</label>
            <select name="status" class="form-select" required>
                <option value="на рассмотрении" @selected($driver->status === 'на рассмотрении')>на рассмотрении</option>
                <option value="активен" @selected($driver->status === 'активен')>активен</option>
                <option value="заблокирован" @selected($driver->status === 'заблокирован')>заблокирован</option>
            </select>
        </div>
        <button class="btn btn-primary">Сохранить</button>
        <a href="{{ route('admin.drivers') }}" class="btn btn-secondary">Назад</a>
    </form>
@endsection
