<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use App\Http\Requests\CarRequest;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->check()) {
            $cars = Car::all();
            return view('cars.read', compact('cars'));
        }

        return view('app');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cars.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CarRequest $request)
    {
        Car::create($request->validated());

        return redirect()->route('app')
            ->with('success', 'Veículo cadastrado com sucesso');
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        return view('cars.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CarRequest $request, Car $car)
    {
        $validated = $request->validated();
        $car->update($validated);

        return redirect()->route('cars.index')
            ->with('success', 'Carro atualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('cars.index')
            ->with('success', 'Produto excluído');
    }

    public function search(Request $request) 
    {
        $placa = strtoupper(str_replace('-', '', $request->input('placa')));    
        $destino = $request->input('destino');

        $car = Car::where('placa', $placa)->first();

        if(!$car) {
            return back()
                ->withErrors(['placa' => "Veículo com placa $placa não encontrado."])
                ->withInput()
                ->with('open_modal', $destino == 'venda' ? 'cv-modal' : 'tw-modal');
        } 

        if($destino == 'custo') {
            return redirect()->route('costs.create', ['car_id' => $car->id]);
        } else {
            return redirect()->route('sales.create', ['car_id' => $car->id]);
        }
    }
}
