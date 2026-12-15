@extends('layouts.app')

@section('content')
    <h2>Мои поездки</h2>

    @if($driver)
        <form method="POST" action="{{ route('driver.auto-accept') }}" class="mb-3">
            @csrf
            <button class="btn btn-sm {{ $driver->auto_accept ? 'btn-success' : 'btn-secondary' }}">
                Автопринятие заказов: {{ $driver->auto_accept ? 'включено' : 'выключено' }}
            </button>
        </form>
    @endif

    @if($activeOrder)
        <div class="alert alert-info">
            <b>Активный заказ #{{ $numbers[$activeOrder->id] ?? $activeOrder->id }}</b><br>
            {{ $activeOrder->pickup_address }} → {{ $activeOrder->destination_address }}<br>
            Статус: {{ $activeOrder->status }}<br>
            <a href="{{ route('orders.show', $activeOrder->id) }}" class="btn btn-sm btn-primary mt-2">Открыть заказ</a>
        </div>
    @endif

    <table class="table">
        <thead>
            <tr><th>ID</th><th>Откуда</th><th>Куда</th><th>Статус</th><th>Цена</th><th>Действие</th></tr>
        </thead>
        <tbody>
        @foreach($orders as $order)
            <tr>
                <td><a href="{{ route('orders.show', $order->id) }}">{{ $numbers[$order->id] ?? $order->id }}</a></td>
                <td>{{ $order->pickup_address }}</td>
                <td>{{ $order->destination_address }}</td>
                <td>{{ $order->status }}</td>
                <td>{{ $order->price }}</td>
                <td>
                    @if(in_array($order->status, ['новый', 'в пути']))
                        <form method="POST" action="{{ route('orders.cancel', $order) }}">
                            @csrf
                            <button class="btn btn-sm btn-danger">Отменить</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
