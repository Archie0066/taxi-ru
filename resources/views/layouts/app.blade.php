<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Такси.Ру</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
        }
        .greeting {
            font-weight: 300;
            color: #d0d8ff;
            font-size: 0.95rem;
        }
        .navbar-space {
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            box-shadow: 0 4px 20px rgba(88, 101, 242, 0.35);
        }
        .navbar-space .navbar-brand,
        .navbar-space .nav-link {
            color: #e6e9ff !important;
        }
        .navbar-space .nav-link:hover {
            color: #9bb0ff !important;
        }
        .footer-space {
            background-color: #1e1b3a;
            color: #cfd4ff;
            border-top: 1px solid #3a356b;
        }
        .footer-space h5 {
            color: #e6e9ff;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-space mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Такси.Ру</a>

        <div class="navbar-nav mx-auto">
            <a class="nav-link" href="{{ route('home') }}">Главная</a>

            @auth('passenger')
                @php
                    $user = Auth::guard('passenger')->user();
                    $isAdmin = $user->email === 'admin@taxipark.ru';
                    $isDriver = \App\Models\Driver::where('phone', $user->phone)
                        ->where('status', 'активен')->exists();
                @endphp

                @if($isAdmin)
                    <a class="nav-link" href="{{ route('admin.orders') }}">Заказы</a>
                    <a class="nav-link" href="{{ route('admin.drivers') }}">Водители</a>
                    <a class="nav-link" href="{{ route('admin.cars') }}">Авто</a>
                    <a class="nav-link" href="{{ route('admin.tariffs') }}">Тарифы</a>
                    <a class="nav-link" href="{{ route('admin.logs') }}">Журнал</a>
                @elseif($isDriver)
                    <a class="nav-link" href="{{ route('driver.orders') }}">Заказы</a>
                    <a class="nav-link" href="{{ route('profile') }}">Личный кабинет</a>
                @else
                    <a class="nav-link" href="{{ route('orders.create') }}">Заказать такси</a>
                    <a class="nav-link" href="{{ route('driver.index') }}">Водителям</a>
                    <a class="nav-link" href="{{ route('profile') }}">Личный кабинет</a>

                    @php
                        $activeOrder = \App\Models\Order::where('passenger_id', $user->id)
                            ->whereIn('status', ['новый', 'в пути'])
                            ->latest()
                            ->first();
                    @endphp

                    @if($activeOrder)
                        <a class="nav-link" href="{{ route('orders.show', $activeOrder->id) }}">Активный заказ</a>
                    @endif
                @endif

                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button class="btn btn-link nav-link" type="submit">Выход</button>
                </form>
            @else
                <a class="nav-link" href="{{ route('orders.create') }}">Заказать такси</a>
                <a class="nav-link" href="{{ route('driver.index') }}">Водителям</a>
                <a class="nav-link" href="{{ route('login') }}">Вход</a>
                <a class="nav-link" href="{{ route('register') }}">Регистрация</a>

                @if(session('guest_order_id'))
                    @php
                        $guestOrder = \App\Models\Order::find(session('guest_order_id'));
                    @endphp
                    @if($guestOrder && in_array($guestOrder->status, ['новый', 'в пути']))
                        <a class="nav-link" href="{{ route('orders.show', $guestOrder->id) }}">Активный заказ</a>
                    @endif
                @endif
            @endauth
        </div>

        <div class="greeting ms-auto">
            @auth('passenger')
                @php
                    $user = Auth::guard('passenger')->user();
                    $isAdmin = $user->email === 'admin@taxipark.ru';
                    $isDriver = \App\Models\Driver::where('phone', $user->phone)
                        ->where('status', 'активен')->exists();
                @endphp

                @if($isAdmin)
                    Админ {{ $user->name }}
                @elseif($isDriver)
                    Спокойных поездок, {{ $user->name }}
                @else
                    Доброго пути, {{ $user->name }}
                @endif
            @else
                Гость
            @endauth
        </div>
    </div>
</nav>

<main class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
</main>

<footer class="footer-space mt-5 py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>Такси.Ру</h5>
                <p>Быстрый заказ такси по городу и области.</p>
            </div>
            <div class="col-md-4">
                <h5>Контакты</h5>
                <p>Телефон: +7 (999) 123-45-67</p>
                <p>Email: info@taxipark.ru</p>
                <p>Адрес: г. Омск, ул. Ленина, 24</p>
            </div>
            <div class="col-md-4">
                <h5>Режим работы</h5>
                <p>Круглосуточно, без выходных</p>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
