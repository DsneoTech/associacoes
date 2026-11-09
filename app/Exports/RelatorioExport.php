<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Exportação genérica de relatório para Excel (.xlsx).
 * Recebe os títulos das colunas, as linhas e, opcionalmente,
 * o formato de cada coluna (ex.: ['C' => '#,##0.00']).
 */
class RelatorioExport implements FromArray, WithHeadings, ShouldAutoSize, WithColumnFormatting, WithStyles, WithTitle, WithStrictNullComparison
{
    public function __construct(
        private array $headings,
        private array $rows,
        private array $formats = [],
        private string $title = 'Relatório'
    ) {
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function columnFormats(): array
    {
        return $this->formats;
    }

    public function styles(Worksheet $sheet): array
    {
        // Quebra de linha nas células com mais de um valor (ex.: contatos)
        $sheet->getStyle($sheet->calculateWorksheetDimension())
            ->getAlignment()
            ->setWrapText(true)
            ->setVertical('top');

        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return mb_substr($this->title, 0, 31);
    }
}
