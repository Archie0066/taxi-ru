<?php

namespace App\Http\Controllers;

use App\Models\Tariff;

class HomeController extends Controller
{
    public function index()
    {
        $tariffs = Tariff::all();
        return view('home', compact('tariffs'));
    }
}
