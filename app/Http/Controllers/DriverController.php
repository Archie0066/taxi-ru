<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Order;
use App\Models\DistributionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverController extends Controller
{
    public function index()
    {
        return view('driver.index');
    }

    public function apply(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'phone' => 'required|unique:drivers',
            'experience' => 'required|integer|min:0',
        ]);

        Driver::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'experience' => $data['experience'],
            'status' => 'на рассмотрении',
        ]);

        return back()->with('success', 'Заявка отправлена');
    }

    private function currentDriver()
    {
        $phone = Auth::guard('passenger')->user()->phone;
        return Driver::where('phone', $phone)->where('status', 'активен')->first();
    }

    public function orders()
    {
        $driver = $this->currentDriver();

        if (!$driver) {
            return redirect()->route('driver.index')->with('success', 'Вы ещё не одобрены как водитель');
        }

        $orders = Order::where('status', 'новый')
            ->where('class', $driver->car?->class)
            ->get();

        $myOrders = Order::where('driver_id', $driver->id)
            ->where('status', 'в пути')
            ->get();

        return view('driver.orders', compact('driver', 'orders', 'myOrders'));
    }

    public function takeOrder(Order $order)
    {
        $driver = $this->currentDriver();

        if (!$driver || $order->status !== 'новый') {
            return back();
        }

        $order->driver_id = $driver->id;
        $order->status = 'в пути';
        $order->save();

        DistributionLog::create([
            'order_id' => $order->id,
            'rule' => 'Водитель ' . $driver->name . ' принял заказ',
        ]);

        return back()->with('success', 'Заказ принят');
    }

    public function completeOrder(Order $order)
    {
        $driver = $this->currentDriver();

        if (!$driver || $order->driver_id !== $driver->id) {
            return back();
        }

        $order->status = 'завершён';
        $order->save();

        DistributionLog::create([
            'order_id' => $order->id,
            'rule' => 'Поездка завершена водителем ' . $driver->name,
        ]);

        return back()->with('success', 'Поездка завершена');
    }

    public function toggleAutoAccept()
    {
        $driver = $this->currentDriver();

        if (!$driver) {
            return back();
        }

        $driver->auto_accept = !$driver->auto_accept;
        $driver->save();

        return back()->with('success', 'Автопринятие ' . ($driver->auto_accept ? 'включено' : 'выключено'));
    }
}
