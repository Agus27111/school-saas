<?php

namespace App\Exports;

use App\Models\Subject;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TeacherTemplateExport implements FromArray, WithHeadings, WithTitle, WithColumnWidths, WithStyles, WithEvents
{
    public function __construct(protected int $schoolId) {}

    public function headings(): array
    {
        return [
            'Nama Lengkap',
            'NIP',
            'Email',
            'Password',
            'Mata Pelajaran',
            'Background Pendidikan',
            'Nomor Telepon',
            'Maksimal JP Mingguan',
        ];
    }

    public function array(): array
    {
        $firstSubject = $this->getSubjects()[0] ?? 'Matematika';

        return [
            ['Drs. Ahmad Fauzi', 'NIP197001012010011001', 'ahmad.fauzi@gmail.com', '12345678', $firstSubject, $firstSubject, '081234567890', 24],
            ['Siti Nurhaliza, S.Pd.', 'NIP198505152015032002', 'siti.nurhaliza@gmail.com', '12345678', 'Bahasa Indonesia, PPKn', $firstSubject, '081298765432', 24],
        ];
    }

    public function title(): string
    {
        return 'Template';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 28,
            'B' => 26,
            'C' => 32,
            'D' => 16,
            'E' => 30,
            'F' => 24,
            'G' => 20,
            'H' => 20,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => 'solid', 'color' => ['rgb' => 'DBEAFE']],
            ],
            'A1' => ['fill' => ['fillType' => 'solid', 'color' => ['rgb' => 'FEF3C7']]],
            'B1' => ['fill' => ['fillType' => 'solid', 'color' => ['rgb' => 'FEF3C7']]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $lastRow = max($sheet->getHighestDataRow(), 3);

                $comments = [
                    'A1' => 'Wajib diisi. Nama lengkap guru.',
                    'B1' => 'Wajib diisi. Nomor Induk Pegawai (NIP), harus unik.',
                    'C1' => 'Opsional. Email untuk login. Jika kosong akan dibuat otomatis dari NIP.',
                    'D1' => 'Opsional. Password login. Jika kosong, default-nya adalah NIP.',
                    'E1' => 'Opsional. Mata pelajaran yang diajar, pisahkan beberapa mapel dengan koma.',
                    'F1' => 'Opsional. Latar belakang pendidikan guru, pilih dari daftar yang tersedia.',
                    'G1' => 'Opsional. Nomor telepon yang bisa dihubungi.',
                    'H1' => 'Opsional. Maksimal jam mengajar per minggu. Jika kosong, default 24 JP.',
                ];

                foreach ($comments as $cell => $text) {
                    $sheet->getComment($cell)->getText()->createTextRun($text);
                }

                $subjects = $this->getSubjects();

                if (! empty($subjects)) {
                    $listSheet = new Worksheet($sheet->getParent(), 'Daftar Mapel');
                    $sheet->getParent()->addSheet($listSheet);

                    foreach ($subjects as $index => $subjectName) {
                        $listSheet->setCellValueExplicit('A'.($index + 1), $subjectName, DataType::TYPE_STRING);
                    }

                    $listSheet->setSheetState(Worksheet::SHEETSTATE_HIDDEN);

                    $backgroundValidation = new DataValidation();
                    $backgroundValidation->setType(DataValidation::TYPE_LIST);
                    $backgroundValidation->setErrorStyle(DataValidation::STYLE_STOP);
                    $backgroundValidation->setAllowBlank(true);
                    $backgroundValidation->setErrorTitle('Mapel tidak valid');
                    $backgroundValidation->setError('Pilih dari daftar mata pelajaran yang tersedia.');
                    $backgroundValidation->setFormula1("'Daftar Mapel'!\$A\$1:\$A\$".count($subjects));
                    $backgroundValidation->setSqref("F3:F{$lastRow}");
                    $sheet->setDataValidation('F3', $backgroundValidation);
                }
            },
        ];
    }

    protected function getSubjects(): array
    {
        return Subject::query()
            ->where('school_id', $this->schoolId)
            ->orderBy('name')
            ->pluck('name')
            ->all();
    }
}