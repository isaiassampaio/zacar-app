<?php

namespace App\Http\Controllers;

use App\Models\Cost;
use Illuminate\Http\Request;
use App\Models\Car;

class CostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $car = null;

        if($request->has('car_id')) {
            $car = Car::with(['costs' => function($query) {
                $query->latest();
            }])->find($request->car_id);
        }

        return view('costs.create', compact('car'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'descricao' => 'required|string|max:255',
            'fornecedor' => 'nullable|string|max:255',
            'valor' => 'required', // Vamos tratar a moeda
            'data_custo' => 'required|date',
        ]);

        // Formatar valor (R$ 1.000,00 -> 1000.00)
        $valor = str_replace('.', '', $data['valor']);
        $valor = str_replace(',', '.', $valor);

        Cost::create([
            'car_id' => $data['car_id'],
            'descricao' => $data['descricao'],
            'fornecedor' => $data['fornecedor'],
            'valor' => $valor,
            'data_custo' => $data['data_custo'], // Certifique-se que o nome da coluna no banco é data_custo ou data
        ]);

        return redirect()->route('costs.create', ['car_id' => $data['car_id']])
            ->with('success', 'Custo lançado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cost $cost)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cost $cost)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cost $cost)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cost $cost)
    {
        $cost->delete();

        $id = $cost->car_id;
        
        return redirect()->route('costs.create', ['car_id' => $id])
            ->with('success', 'Custo excluído');
    }
}
