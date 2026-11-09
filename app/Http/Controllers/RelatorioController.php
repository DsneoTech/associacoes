<?php

namespace App\Http\Controllers;

use App\Services\RelatorioService;
use App\Exports\RelatorioExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class RelatorioController extends Controller
{
    public function __construct(
        private RelatorioService $service
    ) {
    }

    /**
     * Mensalidade e quota por associado (tela).
     */
    public function monthlyQuota(Request $request)
    {
        $search = (string) $request->get('search', '');
        $report = $this->service->monthlyQuota();
        $filtered = $this->service->filterAssociates($report['associates'], $search);

        $perPage = 15;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $associates = new LengthAwarePaginator(
            array_slice($filtered, ($page - 1) * $perPage, $perPage),
            count($filtered),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => ['search' => $search]]
        );

        $data = [
            'associates' => $associates,
            'totals' => $report['totals'],
            'search' => $search,
            'isAproctec' => $this->service->isAproctec(),
        ];

        if ($request->ajax()) {
            return view('report.partials.monthly-quota-list', $data);
        }

        return view('report.monthly-quota', $data);
    }

    /**
     * Mensalidade e quota em PDF (substitui o serviço externo do antigo).
     */
    public function monthlyQuotaPdf()
    {
        set_time_limit(300);

        $report = $this->service->monthlyQuota();

        return Pdf::loadView('report.pdf.monthly-quota', [
            'associates' => $report['associates'],
            'totals' => $report['totals'],
            'isAproctec' => $this->service->isAproctec(),
        ])
            ->setPaper('a4')
            ->stream('mensalidade-quota-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Sinistros (tela com o botão de gerar).
     */
    public function sinisters()
    {
        return view('report.download', [
            'title' => 'Relatório de sinistros',
            'description' => 'Faça o download do relatório de sinistros.',
            'pdfRoute' => route('report.sinisters.pdf'),
        ]);
    }

    public function sinistersPdf()
    {
        set_time_limit(300);

        return Pdf::loadView('report.pdf.sinisters', [
            'sinisters' => $this->service->sinisters(),
        ])
            ->setPaper('a4')
            ->stream('sinistros-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Mensalidade simples (tela com os botões de gerar).
     */
    public function simpleMonthly()
    {
        return view('report.download', [
            'title' => 'Relatório de mensalidades simples',
            'description' => 'Veja todas as informações sobre mensalidades simples dos associados.',
            'pdfRoute' => route('report.simple-monthly.pdf'),
            'excelRoute' => route('report.simple-monthly.excel'),
        ]);
    }

    public function simpleMonthlyPdf()
    {
        set_time_limit(300);

        return Pdf::loadView('report.pdf.simple-monthly', $this->service->simpleMonthly())
            ->setPaper('a4')
            ->stream('mensalidade-simples-' . now()->format('Y-m-d') . '.pdf');
    }

    public function simpleMonthlyExcel()
    {
        $report = $this->service->simpleMonthly();

        $rows = array_map(
            fn ($item) => [$item['id'], $item['associate'], $item['monthly']],
            $report['associates']
        );

        $rows[] = ['', 'TOTAL', $report['total']];

        return Excel::download(
            new RelatorioExport(
                ['Código', 'Associado', 'Mensalidade R$'],
                $rows,
                ['C' => '#,##0.00'],
                'Mensalidade simples'
            ),
            'mensalidade-simples-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Balancete financeiro (filtros).
     */
    public function balance()
    {
        return view('report.balance', $this->service->balanceFilters());
    }

    public function balancePdf(Request $request)
    {
        $validated = $request->validate([
            'datei' => ['required', 'date_format:d/m/Y'],
            'datef' => ['required', 'date_format:d/m/Y', 'after_or_equal:datei'],
            'rubric' => ['required', 'integer', 'exists:tb_Rubrica,idRubrica'],
            'subrubric' => [
                'required',
                'integer',
                Rule::exists('tb_SubRubrica', 'idSubRubrica')
                    ->where('idRubrica', (int) $request->input('rubric')),
            ],
            'situation' => ['required', 'in:1,2'],
            'idmovement' => ['required', 'integer', 'exists:tb_Movimento,idMovimento'],
        ], [
            'datei.required' => 'Informe a data inicial.',
            'datei.date_format' => 'Data inicial inválida. Use dd/mm/aaaa.',
            'datef.required' => 'Informe a data final.',
            'datef.date_format' => 'Data final inválida. Use dd/mm/aaaa.',
            'datef.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
            'rubric.required' => 'Selecione a rubrica.',
            'subrubric.required' => 'Selecione a sub rubrica.',
            'subrubric.exists' => 'A sub rubrica não pertence à rubrica selecionada.',
            'situation.required' => 'Selecione a situação.',
            'idmovement.required' => 'Selecione a movimentação.',
        ]);

        return Pdf::loadView('report.pdf.balance', $this->service->balance($validated))
            ->setPaper('a4', 'landscape')
            ->stream('balancete-financeiro-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Fluxo de caixa (filtros).
     */
    public function cashFlow()
    {
        return view('report.cash-flow', [
            'movements' => $this->service->balanceFilters()['movements'],
        ]);
    }

    public function cashFlowPdf(Request $request)
    {
        $validated = $request->validate([
            'datei' => ['required', 'date_format:d/m/Y'],
            'datef' => ['required', 'date_format:d/m/Y', 'after_or_equal:datei'],
            'idmovement' => ['required', 'integer', 'exists:tb_Movimento,idMovimento'],
        ], [
            'datei.required' => 'Informe a data inicial.',
            'datei.date_format' => 'Data inicial inválida. Use dd/mm/aaaa.',
            'datef.required' => 'Informe a data final.',
            'datef.date_format' => 'Data final inválida. Use dd/mm/aaaa.',
            'datef.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
            'idmovement.required' => 'Selecione a movimentação.',
        ]);

        return Pdf::loadView('report.pdf.cash-flow', $this->service->cashFlow($validated))
            ->setPaper('a4', 'landscape')
            ->stream('fluxo-caixa-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Veículos (filtros, resultado na tela, PDF e Excel).
     */
    public function vehicles(Request $request)
    {
        $input = $this->vehicleFilters($request);
        $columns = $this->service->selectedVehicleColumns($input['columns'] ?? []);

        return view('report.vehicles', [
            'input' => $input,
            'searched' => $request->has('search'),
            'vehicles' => $request->has('search') ? $this->service->vehicles($input) : [],
            'columns' => $columns,
            'availableColumns' => $this->service->vehicleColumnsAvailable(),
            'vehicleTypes' => $this->service->vehicleTypes(),
        ]);
    }

    public function vehiclesPdf(Request $request)
    {
        set_time_limit(300);

        $input = $this->vehicleFilters($request);

        return Pdf::loadView('report.pdf.vehicles', [
            'vehicles' => $this->service->vehicles($input),
            'columns' => $this->service->selectedVehicleColumns($input['columns'] ?? []),
        ])
            ->setPaper('a4', 'landscape')
            ->stream('veiculos-' . now()->format('Y-m-d') . '.pdf');
    }

    public function vehiclesExcel(Request $request)
    {
        $input = $this->vehicleFilters($request);
        $columns = $this->service->selectedVehicleColumns($input['columns'] ?? []);
        $keys = array_keys($columns);

        $rows = array_map(
            fn ($vehicle) => array_map(fn ($key) => $vehicle[$key], $keys),
            $this->service->vehicles($input)
        );

        $priceIndex = array_search('price', $keys, true);
        $formats = $priceIndex === false
            ? []
            : [chr(ord('A') + $priceIndex) => '#,##0.00'];

        return Excel::download(
            new RelatorioExport(array_values($columns), $rows, $formats, 'Veículos'),
            'veiculos-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    private function vehicleFilters(Request $request): array
    {
        return $request->validate([
            'active' => ['nullable', 'boolean'],
            'inactive' => ['nullable', 'boolean'],
            'withengine' => ['nullable', 'boolean'],
            'withoutengine' => ['nullable', 'boolean'],
            'tracker' => ['nullable', 'boolean'],
            'blocker' => ['nullable', 'boolean'],
            'cover' => ['nullable', 'boolean'],
            'vehicletype' => ['nullable', 'integer'],
            'columns' => ['nullable', 'array'],
            'columns.*' => ['string', Rule::in(array_keys($this->service->vehicleColumnsAvailable()))],
        ]);
    }

    /**
     * Veículos com motor (escolha de colunas e PDF).
     */
    public function vehiclesEngine()
    {
        return view('report.vehicles-engine', [
            'availableColumns' => $this->service->engineColumnsAvailable(),
        ]);
    }

    public function vehiclesEnginePdf(Request $request)
    {
        set_time_limit(300);

        $available = $this->service->engineColumnsAvailable();

        $validated = $request->validate([
            'columns' => ['nullable', 'array'],
            'columns.*' => ['string', Rule::in(array_keys($available))],
        ]);

        return Pdf::loadView('report.pdf.vehicles', [
            'title' => 'Relatório de veículos com motor',
            'vehicles' => $this->service->vehiclesWithEngine(),
            'columns' => $this->service->selectedVehicleColumns($validated['columns'] ?? [], $available),
        ])
            ->setPaper('a4', 'landscape')
            ->stream('veiculos-com-motor-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Associados (filtros, resultado na tela, PDF e Excel).
     */
    public function associates(Request $request)
    {
        $input = $this->associateFilters($request);
        $searched = $request->has('search');

        return view('report.associates', [
            'input' => $input,
            'searched' => $searched,
            'associates' => $searched ? $this->service->associates($input) : [],
            'columns' => $this->service->associateColumns($input),
            'options' => $this->service->associateOptions(),
            'states' => $this->service->states(),
        ]);
    }

    public function associatesPdf(Request $request)
    {
        set_time_limit(300);

        $input = $this->associateFilters($request);

        return Pdf::loadView('report.pdf.associates', [
            'associates' => $this->service->associates($input),
            'columns' => $this->service->associateColumns($input),
        ])
            ->setPaper('a4', 'landscape')
            ->stream('associados-' . now()->format('Y-m-d') . '.pdf');
    }

    public function associatesExcel(Request $request)
    {
        $input = $this->associateFilters($request);
        $columns = $this->service->associateColumns($input);

        $rows = array_map(
            fn ($associate) => array_map(
                fn ($key) => is_array($associate[$key]) ? implode("\n", $associate[$key]) : $associate[$key],
                array_keys($columns)
            ),
            $this->service->associates($input)
        );

        return Excel::download(
            new RelatorioExport(array_values($columns), $rows, [], 'Associados'),
            'associados-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    private function associateFilters(Request $request): array
    {
        return $request->validate([
            'active' => ['nullable', 'boolean'],
            'inactive' => ['nullable', 'boolean'],
            'contact' => ['nullable', 'boolean'],
            'partner' => ['nullable', 'boolean'],
            'partnercontact' => ['nullable', 'boolean'],
            'quota' => ['nullable', 'boolean'],
            'address' => ['nullable', 'boolean'],
            'idstate' => ['nullable', 'integer'],
            'idcity' => ['nullable', 'integer'],
        ]);
    }
}
