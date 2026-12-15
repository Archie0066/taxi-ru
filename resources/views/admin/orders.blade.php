@extends('layouts.app')

@section('content')
    <h2>Заказы</h2>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Пассажир</th>
                <th>Водитель</th>
                <th>Класс</th>
                <th>Статус</th>
                <th>Цена</th>
                <th>Управление</th>
            </tr>
        </thead>
        <tbody>
        @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->passenger?->name ?? $order->guest_phone }}</td>
                <td>{{ $order->driver?->name ?? '—' }}</td>
                <td>{{ $order->class }}</td>
                <td>{{ $order->status }}</td>
                <td>{{ $order->price }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="d-flex gap-1">
                        @csrf
                        <select name="driver_id" class="form-select form-select-sm w-auto">
                            <option value="">— без водителя —</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" @selected($order->driver_id === $driver->id)>{{ $driver->name }}</option>
                            @endforeach
                        </select>
                        <select name="status" class="form-select form-select-sm w-auto">
                            <option value="новый" @selected($order->status === 'новый')>новый</option>
                            <option value="в пути" @selected($order->status === 'в пути')>в пути</option>
                            <option value="завершён" @selected($order->status === 'завершён')>завершён</option>
                        </select>
                        <button class="btn btn-sm btn-primary">Сохранить</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
