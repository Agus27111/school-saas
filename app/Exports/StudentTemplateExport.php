<?php

namespace App\Exports;

use App\Models\AcademicYear;
use App\Models\Classes;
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

class StudentTemplateExport implements FromArray, WithHeadings, WithTitle, WithColumnWidths, WithStyles, WithEvents
{
    public function __construct(protected int $schoolId) {}

    public function headings(): array
    {
        return [
            'Nama Lengkap',
            'NIS',
            'Email',
            'Password',
            'Jenis Kelamin',
            'Tanggal Lahir',
            'Alamat',
            'Kelas',
        ];
    }

    public function array(): array
    {
        $firstClass = $this->getClasses()[0] ?? 'X-A';

        return [
            ['Budi Santoso', 'NIS10001', 'budi.santoso@gmail.com', '12345678', 'Laki-laki', '2010-05-14', 'Jl. Merdeka No. 10, Jakarta', $firstClass],
            ['Siti Aminah', 'NIS10002', 'siti.aminah@gmail.com', '12345678', 'Perempuan', '2010-11-02', 'Jl. Melati No. 5, Bandung', $firstClass],
        ];
    }

    public function title(): string
    {
        return 'Template';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 15,
            'C' => 32,
            'D' => 16,
            'E' => 20,
            'F' => 16,
            'G' => 40,
            'H' => 18,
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
            'H1' => ['fill' => ['fillType' => 'solid', 'color' => ['rgb' => 'FEF3C7']]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $lastRow = max($sheet->getHighestDataRow(), 3);

                $comments = [
                    'A1' => 'Wajib diisi. Nama lengkap siswa.',
                    'B1' => 'Wajib diisi. Nomor Induk Siswa (NIS), harus unik.',
                    'C1' => 'Opsional. Email untuk login. Jika kosong akan dibuat otomatis dari NIS.',
                    'D1' => 'Opsional. Password login. Jika kosong, default-nya adalah NIS.',
                    'E1' => 'Opsional. Pilih Laki-laki atau Perempuan.',
                    'F1' => 'Opsional. Format YYYY-MM-DD, contoh: 2010-05-14.',
                    'G1' => 'Opsional. Alamat lengkap siswa.',
                    'H1' => 'Wajib diisi. Pilih kelas dari daftar yang tersedia.',
                ];

                foreach ($comments as $cell => $text) {
                    $sheet->getComment($cell)->getText()->createTextRun($text);
                }

                $genderValidation = new DataValidation();
                $genderValidation->setType(DataValidation::TYPE_LIST);
                $genderValidation->setErrorStyle(DataValidation::STYLE_STOP);
                $genderValidation->setAllowBlank(true);
                $genderValidation->setErrorTitle('Jenis Kelamin tidak valid');
                $genderValidation->setError('Pilih "Laki-laki" atau "Perempuan".');
                $genderValidation->setFormula1('"Laki-laki,Perempuan"');
                $genderValidation->setSqref("E3:E{$lastRow}");
                $sheet->setDataValidation('E3', $genderValidation);

                $classes = $this->getClasses();

                if (! empty($classes)) {
                    $listSheet = new Worksheet($sheet->getParent(), 'Daftar Kelas');
                    $sheet->getParent()->addSheet($listSheet);

                    foreach ($classes as $index => $className) {
                        $listSheet->setCellValueExplicit('A'.($index + 1), $className, DataType::TYPE_STRING);
                    }

                    $listSheet->setSheetState(Worksheet::SHEETSTATE_HIDDEN);

                    $classValidation = new DataValidation();
                    $classValidation->setType(DataValidation::TYPE_LIST);
                    $classValidation->setErrorStyle(DataValidation::STYLE_STOP);
                    $classValidation->setAllowBlank(true);
                    $classValidation->setErrorTitle('Kelas tidak valid');
                    $classValidation->setError('Pilih kelas dari daftar yang tersedia.');
                    $classValidation->setFormula1("'Daftar Kelas'!\$A\$1:\$A\$".count($classes));
                    $classValidation->setSqref("H3:H{$lastRow}");
                    $sheet->setDataValidation('H3', $classValidation);
                }
            },
        ];
    }

    protected function getClasses(): array
    {
        $activeYearId = AcademicYear::query()
            ->where('school_id', $this->schoolId)
            ->where('is_active', true)
            ->value('id');

        return Classes::query()
            ->where('school_id', $this->schoolId)
            ->get()
            ->sortByDesc(fn ($class) => $class->academic_year_id === $activeYearId)
            ->pluck('name')
            ->unique()
            ->values()
            ->all();
    }
}