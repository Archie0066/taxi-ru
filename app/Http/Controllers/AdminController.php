<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Driver;
use App\Models\Car;
use App\Models\Tariff;
use App\Models\DistributionLog;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function orders()
    {
        $orders = Order::with('driver', 'passenger', 'tariff')->orderBy('created_at', 'desc')->get();
        $drivers = Driver::where('status', 'активен')->get();
        return view('admin.orders', compact('orders', 'drivers'));
    }

    public function updateOrder(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required',
            'driver_id' => 'nullable|exists:drivers,id',
        ]);

        $order->status = $data['status'];
        $order->driver_id = $data['driver_id'] ?? null;
        $order->save();

        DistributionLog::create([
            'order_id' => $order->id,
            'rule' => 'Администратор изменил заказ: статус "' . $order->status . '", водитель ' . ($order->driver?->name ?? 'не назначен'),
        ]);

        return back()->with('success', 'Заказ обновлён');
    }

    public function drivers()
    {
        $drivers = Driver::all();
        return view('admin.drivers', compact('drivers'));
    }

    public function editDriver(Driver $driver)
    {
        return view('admin.drivers_edit', compact('driver'));
    }

    public function updateDriver(Request $request, Driver $driver)
    {
        $data = $request->validate([
            'name' => 'required',
            'phone' => 'required|unique:drivers,phone,' . $driver->id,
            'experience' => 'required|integer|min:0',
            'status' => 'required',
        ]);

        $driver->update($data);
        return redirect()->route('admin.drivers')->with('success', 'Водитель обновлён');
    }

    public function deleteDriver(Driver $driver)
    {
        $driver->delete();
        return redirect()->route('admin.drivers')->with('success', 'Водитель удалён');
    }

    public function cars()
    {
        $cars = Car::with('driver')->get();
        $drivers = Driver::where('status', 'активен')->get();
        return view('admin.cars', compact('cars', 'drivers'));
    }

    public function storeCar(Request $request)
    {
        $data = $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'brand' => 'required',
            'model' => 'required',
            'plate_number' => 'required|unique:cars',
            'class' => 'required',
            'status' => 'required',
        ]);

        Car::create($data);
        return back()->with('success', 'Автомобиль добавлен');
    }

    public function tariffs()
    {
        $tariffs = Tariff::all();
        return view('admin.tariffs', compact('tariffs'));
    }

    public function storeTariff(Request $request)
    {
        $data = $request->validate([
            'class' => 'required|unique:tariffs,class',
            'price_per_km' => 'required|numeric|min:0',
            'price_per_min' => 'required|numeric|min:0',
        ]);

        Tariff::create($data);
        return back()->with('success', 'Тариф добавлен');
    }

    public function updateTariff(Request $request, Tariff $tariff)
    {
        $data = $request->validate([
            'class' => 'required|unique:tariffs,class,' . $tariff->id,
            'price_per_km' => 'required|numeric|min:0',
            'price_per_min' => 'required|numeric|min:0',
        ]);

        $tariff->update($data);
        return back()->with('success', 'Тариф обновлён');
    }

    public function deleteTariff(Tariff $tariff)
    {
        if ($tariff->orders()->exists()) {
            return back()->with('success', 'Нельзя удалить тариф: есть связанные заказы');
        }

        $tariff->delete();
        return back()->with('success', 'Тариф удалён');
    }

    public function logs()
    {
        $logs = DistributionLog::with('order')->orderBy('created_at', 'desc')->get();
        return view('admin.logs', compact('logs'));
    }

    public function approveDriver(Driver $driver)
    {
        $driver->status = 'активен';
        $driver->save();
        return back()->with('success', 'Заявка одобрена');
    }
}
