<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Http\Requests\SaleRequest; 
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Car;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->check()) {
            $sales = Sale::all();

            return view('sales.read', compact('sales'));
        }

        return view('app');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $selectedCar = null;

        if ($request->has('car_id')) {
            $selectedCar = Car::find($request->get('car_id'));
        }

        return view('sales.create', compact('selectedCar'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(SaleRequest $request)
    {

        $data = $request->validated();

        $sale = DB::transaction(function () use (&$data) {
            if($data['tem_troca'] === 'sim' && !empty($data['troca'])) {
                $trocaData = $data['troca'];

                $newCar = Car::create([
                    'placa'           => strtoupper($trocaData['placa']),
                    'marca'           => strtoupper($trocaData['marca']),
                    'modelo'          => strtoupper($trocaData['modelo']),
                    'ano_fab'         => $trocaData['ano_fab'],
                    'ano_mod'         => $trocaData['ano_mod'],
                    'cor'             => strtoupper($trocaData['cor']),
                    'combustivel'     => $trocaData['combustivel'],
                    'renavam'         => $trocaData['renavam'],
                    'chassi'          => strtoupper($trocaData['chassi']),
                    'quilometragem'   => $trocaData['km'],
                    'valor_aquisicao' => $trocaData['valor_aquisicao'],
                ]);

                $valorFormatado = number_format($trocaData['valor_aquisicao'], 2, ',', '.');

                $textoTroca = "\n- R\${$valorFormatado} representados pelo veículo: \Placa: {$newCar->placa} \nMarca: {$newCar->marca} \nModelo:{$newCar->modelo} \n Ano/Modelo: {$newCar->ano_fab}/{$newCar->ano_mod} \nCor: {$newCar->cor} \nRenavam: {$newCar->renavam} \nChassi: {$newCar->chassi}";

                $data['forma_de_pagamento'] = ($data['forma_de_pagamento'] ?? '') . $textoTroca;
            }
            return Sale::create($data); 
        });

        return redirect()->route('sales.pdf', $sale->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        //
    }

    public function generatePdf(Sale $sale) {
        $titulo = $sale->car->placa ?? 'Contrato';
        $pdf = Pdf::loadView('sales.generate-pdf', ['sale' => $sale]);

        return $pdf->stream("$titulo.pdf");
        
    }
}
