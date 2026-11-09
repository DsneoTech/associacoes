<?php

namespace App\Http\Controllers;

use App\Services\VistoriaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\VistoriaPdfService;

class VistoriaController extends Controller
{
    public function __construct(
        private VistoriaService $service,
        private VistoriaPdfService $pdfService
    ) {
    }

    public function index(
        Request $request
    ) {
        $filters = [
            'search' =>
                $request->get('search'),
        ];

        $inspections =
            $this->service->paginate(
                $filters,
                15
            );

        if ($request->ajax()) {
            return view(
                'overhaul.partials.table',
                compact(
                    'inspections',
                    'filters'
                )
            );
        }

        return view(
            'overhaul.list',
            compact(
                'inspections',
                'filters'
            )
        );
    }

    /*
     * Cria o pré-cadastro da vistoria
     * a partir de um veículo.
     */
    public function preRegistration(
        int $idVehicle
    ) {
        $inspection =
            $this->service
                ->createPreRegistration(
                    $idVehicle
                );

        $this->pdfService->generate(
            $inspection->idVistoria
        );

        return redirect()
            ->route(
                'overhaul.pdf',
                $inspection->idVistoria
            );
    }

    public function create(
        int $idInspection
    ) {
        $overhaul =
            $this->service
                ->getCreateData(
                    $idInspection
                );

        return view(
            'overhaul.create',
            compact('overhaul')
        );
    }

    public function store(
        Request $request,
        int $idInspection
    ) {
        $validated =
            $request->validate([
                'idtypeinspection' =>
                    'required|integer|between:1,10',

                'inspectionothers' =>
                    'nullable|string|max:50',

                'inspectionitems' =>
                    'nullable|array',

                'inspectionitems.*.id' =>
                    'required|integer',

                'inspectionitems.*.type' =>
                    'nullable|string|max:10',

                'inspectionitems.*.value' =>
                    'nullable|string|max:45',

                'inspectionitems.*.check' =>
                    'nullable',

                'inspectionitems.*.multiple' =>
                    'nullable|array',

                'inspectionitems.*.multiple.*.idoption' =>
                    'required|integer',

                'inspectionitems.*.multiple.*.check' =>
                    'nullable',

                'photos' =>
                    'nullable|array',

                'photos.*' =>
                    'image|mimes:jpg,jpeg,png,gif|max:10240',
            ]);

        $idPerson =
            Auth::user()?->pessoa?->idPessoa;

        if (!$idPerson) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Não foi possível identificar o vistoriador.'
                );
        }

        $this->service->create(
            $idInspection,
            (int) $idPerson,
            (int) $validated['idtypeinspection'],
            $validated['inspectionothers'] ?? null,
            $validated['inspectionitems'] ?? []
        );

        if ($request->hasFile('photos')) {
            $this->service->addPhotos(
                $idInspection,
                $request->file('photos')
            );
        }

        return redirect()
            ->route(
                'overhaul.show',
                $idInspection
            )
            ->with(
                'success',
                'Vistoria cadastrada com sucesso.'
            );
    }

    public function show(
        int $idInspection
    ) {
        $overhaul =
            $this->service->find(
                $idInspection
            );

        return view(
            'overhaul.show',
            compact('overhaul')
        );
    }

    public function pdf(
        int $idInspection
    ) {
        return $this->pdfService->download(
            $idInspection
        );
    }
}