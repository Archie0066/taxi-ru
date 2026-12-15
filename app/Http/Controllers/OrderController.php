<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Tariff;
use App\Models\Driver;
use App\Models\DistributionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function create()
    {
        $tariffs = Tariff::all();
        return view('orders.create', compact('tariffs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pickup_address' => 'required',
            'destination_address' => 'required',
            'class' => 'required',
            'guest_phone' => 'nullable|string',
        ]);

        $tariff = Tariff::where('class', $data['class'])->first();
        $price = $tariff ? $tariff->price_per_km * 10 : 0;

        $order = Order::create([
            'passenger_id' => Auth::guard('passenger')->id(),
            'tariff_id' => $tariff->id,
            'pickup_address' => $data['pickup_address'],
            'destination_address' => $data['destination_address'],
            'class' => $data['class'],
            'price' => $price,
            'status' => 'новый',
            'guest_phone' => $data['guest_phone'] ?? null,
        ]);

        if (!Auth::guard('passenger')->check()) {
            session(['guest_order_id' => $order->id]);
        }

        $this->autoAssign($order);

        return redirect()->route('orders.show', $order->id);
    }

    private function autoAssign(Order $order)
    {
        $drivers = Driver::where('status', 'активен')
            ->where('auto_accept', true)
            ->whereHas('car', function ($q) use ($order) {
                $q->where('class', $order->class)->where('status', 'свободен');
            })
            ->get();

        if ($drivers->isEmpty()) {
            return;
        }

        $driver = $drivers->first();
        $order->driver_id = $driver->id;
        $order->status = 'в пути';
        $order->save();

        DistributionLog::create([
            'order_id' => $order->id,
            'rule' => 'Автопринятие: заказ назначен водителю ' . $driver->name,
        ]);
    }

    public function show($id)
    {
        $order = Order::with('driver', 'tariff', 'logs')->findOrFail($id);

        $userNumber = Order::where('passenger_id', $order->passenger_id)
            ->where('id', '<=', $order->id)
            ->count();

        return view('orders.show', compact('order', 'userNumber'));
    }

    public function index()
    {
        $user = Auth::guard('passenger')->user();

        $driver = Driver::where('phone', $user->phone)
            ->where('status', 'активен')
            ->first();

        $orders = Order::where('passenger_id', $user->id)
            ->when($driver, function ($query) use ($driver) {
                $query->orWhere(function ($q) use ($driver) {
                    $q->where('driver_id', $driver->id)
                      ->whereIn('status', ['в пути', 'завершён', 'отменён']);
                });
            })
            ->orderBy('created_at', 'asc')
            ->get();

        $numbers = [];
        $counter = 1;
        foreach ($orders as $o) {
            $numbers[$o->id] = $counter++;
        }

        $orders = $orders->reverse();

        $activeOrder = Order::where('passenger_id', $user->id)
            ->whereIn('status', ['новый', 'в пути'])
            ->latest()
            ->first();

        return view('orders.index', compact('orders', 'activeOrder', 'driver', 'numbers'));
    }

    public function profile()
    {
        return $this->index();
    }

    public function cancel(Order $order)
    {
        $user = Auth::guard('passenger')->user();

        if ($order->passenger_id !== $user->id) {
            abort(403, 'Нет доступа');
        }

        if (in_array($order->status, ['новый', 'в пути'])) {
            $order->status = 'отменён';
            $order->save();

            DistributionLog::create([
                'order_id' => $order->id,
                'rule' => 'Заказ отменён пассажиром',
            ]);
        }

        return back()->with('success', 'Заказ отменён');
    }
}
