@extends('layouts.app')

@section('content')
    <h2>Журнал распределения</h2>
    <table class="table">
        <thead><tr><th>ID</th><th>Заказ</th><th>Правило</th><th>Дата</th></tr></thead>
        <tbody>
        @foreach($logs as $log)
            <tr>
                <td>{{ $log->id }}</td>
                <td>{{ $log->order_id }}</td>
                <td>{{ $log->rule }}</td>
                <td>{{ $log->created_at }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
