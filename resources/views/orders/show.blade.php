@extends('layouts.app')

@section('content')
    <h2>Заказ #{{ $userNumber ?? $order->id }}</h2>
    <p><b>Откуда:</b> {{ $order->pickup_address }}</p>
    <p><b>Куда:</b> {{ $order->destination_address }}</p>
    <p><b>Класс:</b> {{ $order->class }}</p>
    <p><b>Стоимость:</b> {{ $order->price }}</p>
    <p><b>Статус:</b> {{ $order->status }}</p>
    <p><b>Водитель:</b> {{ $order->driver?->name ?? 'не назначен' }}</p>

    @if(in_array($order->status, ['новый', 'в пути']))
        <form method="POST" action="{{ route('orders.cancel', $order) }}">
            @csrf
            <button class="btn btn-danger">Отменить поездку</button>
        </form>
    @endif

    <h4>Журнал распределения</h4>
    <ul>
        @foreach($order->logs as $log)
            <li>{{ $log->created_at }} — {{ $log->rule }}</li>
        @endforeach
    </ul>
@endsection
