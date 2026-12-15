@extends('layouts.app')

@section('content')
    <h1>Такси.Ру</h1>
    <p>Быстрый заказ такси. Выберите класс автомобиля и оформите поездку.</p>
    <p><b>Телефон диспетчера:</b> +7 (999) 123-45-67</p>

    <h3>Преимущества</h3>
    <ul>
        <li>Собственный автопарк</li>
        <li>Фиксированные тарифы</li>
        <li>Круглосуточная работа</li>
    </ul>

    <h3>Тарифы</h3>
    <table class="table">
        <thead>
            <tr><th>Класс</th><th>Цена за км</th><th>Цена за минуту</th></tr>
        </thead>
        <tbody>
        @foreach($tariffs as $tariff)
            <tr>
                <td>{{ $tariff->class }}</td>
                <td>{{ $tariff->price_per_km }}</td>
                <td>{{ $tariff->price_per_min }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <a href="{{ route('orders.create') }}" class="btn btn-primary">Заказать такси</a>
@endsection
