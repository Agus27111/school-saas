<?php

namespace Modules\TryoutOnline\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class TemplateQuestionExport implements FromCollection, WithHeadings, ShouldAutoSize, WithTitle
{
    public function collection()
    {
        return collect([
            [
                'pertanyaan' => 'Ibu kota Indonesia adalah...',
                'opsi_a' => 'Jakarta',
                'opsi_b' => 'Bandung',
                'opsi_c' => 'Surabaya',
                'opsi_d' => 'Medan',
                'opsi_e' => '',
                'kunci' => 'A',
                'poin' => '5',
                'pembahasan' => 'Jakarta adalah ibu kota negara Indonesia.'
            ],
            [
                'pertanyaan' => '2 + 2 = ...',
                'opsi_a' => '3',
                'opsi_b' => '4',
                'opsi_c' => '5',
                'opsi_d' => '6',
                'opsi_e' => '',
                'kunci' => 'B',
                'poin' => '5',
                'pembahasan' => 'Penjumlahan dasar.'
            ]
        ]);
    }

    public function headings(): array
    {
        return [
            'pertanyaan',
            'opsi_a',
            'opsi_b',
            'opsi_c',
            'opsi_d',
            'opsi_e',
            'kunci',
            'poin',
            'pembahasan'
        ];
    }

    public function title(): string
    {
        return 'Template Impor Soal';
    }
}
