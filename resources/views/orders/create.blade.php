@extends('layouts.app')

@section('content')
    <h2>Заказ такси</h2>
    <form method="POST" action="{{ route('orders.store') }}">
        @csrf
        <div class="mb-3">
            <label>Адрес подачи</label>
            <input type="text" name="pickup_address" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Адрес назначения</label>
            <input type="text" name="destination_address" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Класс автомобиля</label>
            <select name="class" class="form-select" required>
                @foreach($tariffs as $tariff)
                    <option value="{{ $tariff->class }}">{{ $tariff->class }}</option>
                @endforeach
            </select>
        </div>
        @guest('passenger')
            <div class="mb-3">
                <label>Телефон (для гостя)</label>
                <input type="text" name="guest_phone" class="form-control" required>
            </div>
        @endguest
        <button class="btn btn-primary">Заказать</button>
    </form>
@endsection
