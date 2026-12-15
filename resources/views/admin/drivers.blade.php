@extends('layouts.app')

@section('content')
    <h2>Водители</h2>

    <table class="table">
        <thead>
            <tr><th>ID</th><th>Имя</th><th>Телефон</th><th>Стаж</th><th>Статус</th><th>Действия</th></tr>
        </thead>
        <tbody>
        @foreach($drivers as $driver)
            <tr>
                <td>{{ $driver->id }}</td>
                <td>{{ $driver->name }}</td>
                <td>{{ $driver->phone }}</td>
                <td>{{ $driver->experience }}</td>
                <td>{{ $driver->status }}</td>
                <td>
                    <a href="{{ route('admin.drivers.edit', $driver) }}" class="btn btn-sm btn-warning">Редактировать</a>

                    @if($driver->status === 'на рассмотрении')
                        <form method="POST" action="{{ route('admin.driver.approve', $driver) }}" style="display:inline">
                            @csrf
                            <button class="btn btn-sm btn-success">Одобрить</button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.drivers.delete', $driver) }}" style="display:inline" onsubmit="return confirm('Удалить водителя?')">
                        @csrf
                        <button class="btn btn-sm btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
