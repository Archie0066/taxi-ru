@extends('layouts.app')

@section('content')
    <h2>Заказы для водителя {{ $driver->name }}</h2>

    <form method="POST" action="{{ route('driver.auto-accept') }}" class="mb-3">
        @csrf
        <button class="btn btn-sm {{ $driver->auto_accept ? 'btn-success' : 'btn-secondary' }}">
            Автопринятие: {{ $driver->auto_accept ? 'включено' : 'выключено' }}
        </button>
    </form>

    <h4>Мои активные заказы</h4>
    @if($myOrders->isEmpty())
        <p>Активных заказов нет.</p>
    @else
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Откуда</th><th>Куда</th><th>Класс</th><th>Статус</th><th>Действие</th></tr>
            </thead>
            <tbody>
            @foreach($myOrders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->pickup_address }}</td>
                    <td>{{ $order->destination_address }}</td>
                    <td>{{ $order->class }}</td>
                    <td>{{ $order->status }}</td>
                    <td>
                        @if($order->status === 'в пути')
                            <form method="POST" action="{{ route('driver.order.complete', $order) }}">
                                @csrf
                                <button class="btn btn-sm btn-success">Завершить</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <h4>Свободные заказы (класс {{ $driver->car?->class ?? '—' }})</h4>
    @if($orders->isEmpty())
        <p>Свободных заказов нет.</p>
    @else
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Откуда</th><th>Куда</th><th>Класс</th><th>Действие</th></tr>
            </thead>
            <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->pickup_address }}</td>
                    <td>{{ $order->destination_address }}</td>
                    <td>{{ $order->class }}</td>
                    <td>
                        <form method="POST" action="{{ route('driver.order.take', $order) }}">
                            @csrf
                            <button class="btn btn-sm btn-primary">Принять</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
