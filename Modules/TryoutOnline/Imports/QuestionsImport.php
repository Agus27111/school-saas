<?php

namespace Modules\TryoutOnline\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Modules\TryoutOnline\Models\TryoutQuestion;
use Modules\TryoutOnline\Models\TryoutQuestionOption;

class QuestionsImport implements ToCollection, WithHeadingRow
{
    protected $packageId;

    public function __construct(int $packageId)
    {
        $this->packageId = $packageId;
    }

    public function collection(Collection $rows)
    {
        $orderNumber = TryoutQuestion::where('tryout_package_id', $this->packageId)->count() + 1;

        foreach ($rows as $row) {
            if (empty($row['pertanyaan'])) {
                continue;
            }

            // 1. Simpan Pertanyaan
            $question = TryoutQuestion::create([
                'tryout_package_id' => $this->packageId,
                'question_text' => $row['pertanyaan'],
                'explanation' => $row['pembahasan'] ?? null,
                'question_type' => 'multiple_choice',
                'order_number' => $orderNumber++,
                'points' => $row['poin'] ?? 5,
            ]);

            // 2. Simpan Opsi Jawaban (A-E)
            $options = [
                'A' => $row['opsi_a'] ?? null,
                'B' => $row['opsi_b'] ?? null,
                'C' => $row['opsi_c'] ?? null,
                'D' => $row['opsi_d'] ?? null,
                'E' => $row['opsi_e'] ?? null,
            ];

            $kunci = strtoupper(trim($row['kunci'] ?? ''));

            $optionOrder = 1;
            foreach ($options as $key => $text) {
                if (empty($text)) {
                    continue;
                }

                TryoutQuestionOption::create([
                    'tryout_question_id' => $question->id,
                    'option_text' => $text,
                    'is_correct' => ($kunci === $key),
                    'order_number' => $optionOrder++,
                ]);
            }
        }
    }
}
