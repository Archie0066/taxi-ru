@extends('layouts.app')

@section('content')
    <h2>Автомобили</h2>

    @if($cars->isNotEmpty())
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Марка</th><th>Модель</th><th>Госномер</th><th>Класс</th><th>Статус</th><th>Водитель</th></tr>
            </thead>
            <tbody>
            @foreach($cars as $car)
                <tr>
                    <td>{{ $car->id }}</td>
                    <td>{{ $car->brand }}</td>
                    <td>{{ $car->model }}</td>
                    <td>{{ $car->plate_number }}</td>
                    <td>{{ $car->class }}</td>
                    <td>{{ $car->status }}</td>
                    <td>{{ $car->driver?->name ?? '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <p>Автомобилей пока нет.</p>
    @endif

    <h4>Добавить автомобиль</h4>
    <form method="POST" action="{{ route('admin.cars.store') }}">
        @csrf
        <div class="mb-3">
            <label>Водитель</label>
            <select name="driver_id" class="form-select" required>
                @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Марка</label>
            <input type="text" name="brand" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Модель</label>
            <input type="text" name="model" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Госномер</label>
            <input type="text" name="plate_number" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Класс</label>
            <select name="class" class="form-select" required>
                <option value="Эконом">Эконом</option>
                <option value="Комфорт">Комфорт</option>
                <option value="Бизнес">Бизнес</option>
                <option value="Доставка">Доставка</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Статус</label>
            <select name="status" class="form-select" required>
                <option value="свободен">свободен</option>
                <option value="занят">занят</option>
                <option value="на ремонте">на ремонте</option>
            </select>
        </div>
        <button class="btn btn-primary">Добавить</button>
    </form>
@endsection
