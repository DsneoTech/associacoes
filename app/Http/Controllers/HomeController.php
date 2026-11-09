<?php

namespace App\Http\Controllers;

use App\Services\HomeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct(
        protected HomeService $service
    ) {
    }

    public function index()
    {
        $idTipoPermissao = (int) (Auth::user()->pessoa->idTipoPermissao ?? 0);

        return view(
            'home',
            $this->service->getDashboardData($idTipoPermissao)
        );
    }

    /**
     * Consultar veículo pela placa (cartão da página inicial).
     */
    public function consultVehicle(Request $request)
    {
        $validated = $request->validate([
            'board' => ['required', 'string', 'max:10'],
        ], [
            'board.required' => 'Informe a placa.',
        ]);

        $vehicle = $this->service->consultVehicle($validated['board']);

        if (!$vehicle) {
            return response()->json([
                'message' => 'Veículo não encontrado no sistema.',
            ], 404);
        }

        return response()->json($vehicle);
    }
}
