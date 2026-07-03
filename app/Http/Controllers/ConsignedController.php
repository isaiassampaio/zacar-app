<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConsignedRequest;
use App\Models\Car;
use App\Models\Consigned;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ConsignedController extends Controller
{
    public function index()
    {
        return redirect()->route('consigneds.create');
    }

    public function create()
    {
        return view('consigneds.create');
    }

    public function store(ConsignedRequest $request)
    {
        $data = $request->validated();

        $consigned = DB::transaction(function () use ($data) {
            // O veículo consignado também entra no estoque com o valor combinado no contrato.
            Car::create([
                'placa' => $data['placa'],
                'marca' => $data['marca'],
                'modelo' => $data['modelo'],
                'ano_fab' => $data['ano_fab'],
                'ano_mod' => $data['ano_mod'],
                'cor' => $data['cor'],
                'renavam' => $data['renavam'],
                'chassi' => $data['chassi'],
                'quilometragem' => $data['quilometragem'],
                'valor_aquisicao' => $data['preco_consignado'],
            ]);

            return Consigned::create($data);
        });

        $this->savePdf($consigned);

        return redirect()
            ->route('consigneds.pdf', $consigned)
            ->with('success', 'Contrato de consignação gerado com sucesso.');
    }

    public function show(Consigned $consigned)
    {
        return redirect()->route('consigneds.pdf', $consigned);
    }

    public function generatePdf(Consigned $consigned)
    {
        $pdfPath = $this->pdfPath($consigned);

        if (! Storage::disk('public')->exists($pdfPath)) {
            $this->savePdf($consigned);
        }

        return response()->file(
            storage_path('app/public/' . $pdfPath),
            ['Content-Type' => 'application/pdf']
        );
    }

    private function savePdf(Consigned $consigned): string
    {
        $pdf = Pdf::loadView('consigneds.generate-pdf', [
            'consigned' => $consigned,
        ]);

        $path = $this->pdfPath($consigned);

        Storage::disk('public')->put($path, $pdf->output());

        $consigned->forceFill([
            'pdf_path' => $path,
        ])->saveQuietly();

        return $path;
    }

    private function pdfPath(Consigned $consigned): string
    {
        $placa = $consigned->placa ? Str::slug($consigned->placa, '-') : 'sem-placa';

        return "contracts/consignacao/contrato-consignacao-{$consigned->id}-{$placa}.pdf";
    }
}
