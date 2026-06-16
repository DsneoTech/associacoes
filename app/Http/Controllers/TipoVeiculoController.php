<?php

namespace App\Http\Controllers;

use App\Services\TipoVeiculoService;
use Illuminate\Http\Request;

class TipoVeiculoController extends Controller
{
    private TipoVeiculoService $service;

    public function __construct(TipoVeiculoService $service)
    {
        $this->service = $service;
    }

    /**
     * List with filters, pagination and AJAX
     */
    public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('search'),
        ];

        $typeVehicles = $this->service->paginate($filters, 10);

        if ($request->ajax()) {
            return view(
                'typevehicle.partials.table',
                compact('typeVehicles', 'filters')
            );
        }

        return view(
            'typevehicle.list',
            compact('typeVehicles', 'filters')
        );
    }

    /**
     * Create form
     */
    public function create()
    {
        return view('typevehicle.create');
    }

    /**
     * Store
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
        ]);

        $this->service->create($request->all());

        return redirect()
            ->route('typevehicle.index')
            ->with('success', 'Vehicle type created successfully.');
    }

    /**
     * Show
     */
    public function show($id)
    {
        $typeVehicle = $this->service->find($id);

        if (!$typeVehicle) {
            return redirect()
                ->route('typevehicle.index')
                ->with('error', 'Vehicle type not found.');
        }

        return view('typevehicle.show', compact('typeVehicle'));
    }

    /**
     * Edit form
     */
    public function edit($id)
    {
        $typeVehicle = $this->service->find($id);

        if (!$typeVehicle) {
            return redirect()
                ->route('typevehicle.index')
                ->with('error', 'Vehicle type not found.');
        }

        return view('typevehicle.edit', compact('typeVehicle'));
    }

    /**
     * Update
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string|max:255',
        ]);

        $updated = $this->service->update($id, $request->all());

        if (!$updated) {
            return redirect()
                ->route('typevehicle.index')
                ->with('error', 'Vehicle type not found.');
        }

        return redirect()
            ->route('typevehicle.index')
            ->with('success', 'Vehicle type updated successfully.');
    }

    /**
     * Soft delete
     */
    public function destroy($id)
    {
        $this->service->destroy($id);

        return redirect()
            ->route('typevehicle.index')
            ->with('success', 'Vehicle type deactivated successfully.');
    }

    /**
     * Restore
     */
    public function restore($id)
    {
        $this->service->restore($id);

        return redirect()
            ->route('typevehicle.index')
            ->with('success', 'Vehicle type restored successfully.');
    }
}