@extends('layouts.app')

@section('content')
    <h2>Водителям</h2>
    <p>Условия работы: гибкий график, выплаты ежедневно.</p>

    <h4>Заявка на подключение</h4>
    <form method="POST" action="{{ route('driver.apply') }}">
        @csrf
        <div class="mb-3">
            <label>Имя</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Телефон</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Стаж вождения (лет)</label>
            <input type="number" name="experience" class="form-control" required>
        </div>
        <button class="btn btn-primary">Отправить заявку</button>
    </form>
@endsection
