<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class VistoriaPdfService
{
    public function __construct(
        private VistoriaService $vistoriaService
    ) {
    }

    public function generate(
        int $idInspection
    ): string {
        $data = $this->vistoriaService
            ->find($idInspection);

        $association = strtolower(
            (string) config(
                'app.association_name',
                ''
            )
        );

        $view = $association === 'aproctec'
            ? 'overhaul.pdf.registration-aproctec'
            : 'overhaul.pdf.registration';

        $pdf = Pdf::loadView(
            $view,
            $data
        );

        $directory =
            "vistorias/{$idInspection}";

        Storage::disk('public')
            ->makeDirectory($directory);

        $path =
            "{$directory}/vistoria.pdf";

        Storage::disk('public')->put(
            $path,
            $pdf->output()
        );

        return $path;
    }

    public function download(
        int $idInspection
    ) {
        $data = $this->vistoriaService
            ->find($idInspection);

        $association = strtolower(
            (string) config(
                'app.association_name',
                ''
            )
        );

        $view = $association === 'aproctec'
            ? 'overhaul.pdf.registration-aproctec'
            : 'overhaul.pdf.registration';

        return Pdf::loadView(
            $view,
            $data
        )->stream(
            "vistoria-{$idInspection}.pdf"
        );
    }
}