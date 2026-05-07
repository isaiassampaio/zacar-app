<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Car;
use App\Models\Cost;
use App\Models\Sale;

class SiteController extends Controller
{
    public function index(): View {

        $car = Car::orderBy('id', 'desc')->first();
        $cost = Cost::orderBy('id', 'desc')->first();
        $car_cost = $cost ? Car::find($cost->car_id) : null;
        $sale = Sale::orderBy('id', 'desc')->first();
        $car_sale = $sale ? Car::find($sale->car_id) : null;

        return view('app', compact('car', 'cost', 'car_cost', 'sale', 'car_sale'));
    }
}
