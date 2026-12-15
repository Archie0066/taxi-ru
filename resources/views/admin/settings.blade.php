@extends('layouts.app')

@section('content')
    <h2>Настройки автораспределения</h2>
    <form method="POST" action="{{ route('admin.settings.save') }}">
        @csrf
        <div class="mb-3">
            <label>Радиус подачи (км)</label>
            <input type="number" name="radius" class="form-control" value="{{ $settings['radius'] ?? 5 }}">
        </div>
        <div class="mb-3">
            <label>Лимит заказов на водителя</label>
            <input type="number" name="driver_limit" class="form-control" value="{{ $settings['driver_limit'] ?? 1 }}">
        </div>
        <div class="mb-3">
            <label>Время ожидания (мин)</label>
            <input type="number" name="wait_time" class="form-control" value="{{ $settings['wait_time'] ?? 10 }}">
        </div>
        <button class="btn btn-primary">Сохранить</button>
    </form>
@endsection
