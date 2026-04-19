<?php

namespace Modules\TryoutOnline\Database\Seeders;

use Modules\TryoutOnline\Models\TryoutPackage;
use Modules\TryoutOnline\Models\TryoutQuestion;
use Modules\TryoutOnline\Models\TryoutQuestionOption;
use Illuminate\Database\Seeder;

class TryoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Paket Try Out 1
        $package1 = TryoutPackage::create([
            'title' => 'Try Out UTBK 2025 - Paket 1',
            'description' => 'Paket try out pertama untuk persiapan UTBK 2025 dengan soal-soal dasar pengetahuan umum.',
            'duration_minutes' => 120,
            'passing_grade' => 70,
            'is_active' => true,
        ]);

        // Soal untuk Paket 1
        $questions1 = [
            ['question' => 'Apa ibukota Indonesia?', 'options' => ['Jakarta', 'Surabaya', 'Bandung', 'Medan'], 'correct' => 0],
            ['question' => 'Siapa presiden pertama Indonesia?', 'options' => ['Soekarno', 'Soeharto', 'Habibie', 'Megawati'], 'correct' => 0],
            ['question' => 'Lagu kebangsaan Indonesia adalah?', 'options' => ['Indonesia Raya', 'Garuda Pancasila', 'Bagimu Negeri', 'Tanah Airku'], 'correct' => 0],
            ['question' => 'Berapa jumlah provinsi di Indonesia saat ini?', 'options' => ['32', '33', '34', '38'], 'correct' => 3],
            ['question' => 'Pancasila terdiri dari berapa sila?', 'options' => ['3', '4', '5', '6'], 'correct' => 2],
            ['question' => 'Hari kemerdekaan Indonesia adalah?', 'options' => ['17 Agustus 1945', '17 Agustus 1944', '18 Agustus 1945', '16 Agustus 1945'], 'correct' => 0],
            ['question' => 'Mata uang Indonesia adalah?', 'options' => ['Rupiah', 'Ringgit', 'Baht', 'Peso'], 'correct' => 0],
            ['question' => 'Pulau terbesar di Indonesia adalah?', 'options' => ['Jawa', 'Sumatra', 'Kalimantan', 'Papua'], 'correct' => 2],
            ['question' => 'Gunung tertinggi di Indonesia adalah?', 'options' => ['Gunung Merapi', 'Gunung Bromo', 'Puncak Jaya', 'Gunung Rinjani'], 'correct' => 2],
            ['question' => 'Organisasi ASEAN didirikan pada tahun?', 'options' => ['1965', '1967', '1969', '1970'], 'correct' => 1],
            ['question' => 'Ibukota Jawa Barat adalah?', 'options' => ['Bogor', 'Bekasi', 'Bandung', 'Cirebon'], 'correct' => 2],
            ['question' => 'Danau terbesar di Indonesia adalah?', 'options' => ['Danau Toba', 'Danau Maninjau', 'Danau Singkarak', 'Danau Sentani'], 'correct' => 0],
            ['question' => 'Bendera Indonesia terdiri dari warna?', 'options' => ['Merah Putih', 'Merah Biru', 'Putih Biru', 'Merah Kuning'], 'correct' => 0],
            ['question' => 'Hari Pendidikan Nasional diperingati setiap tanggal?', 'options' => ['2 Mei', '17 Agustus', '1 Juni', '10 November'], 'correct' => 0],
            ['question' => 'Lambang negara Indonesia adalah?', 'options' => ['Garuda Pancasila', 'Elang Jawa', 'Burung Cendrawasih', 'Harimau Sumatra'], 'correct' => 0],
            ['question' => 'Selat yang memisahkan Pulau Jawa dan Sumatra adalah?', 'options' => ['Selat Bali', 'Selat Sunda', 'Selat Makassar', 'Selat Lombok'], 'correct' => 1],
            ['question' => 'Proklamasi kemerdekaan Indonesia dibacakan di?', 'options' => ['Istana Merdeka', 'Jalan Pegangsaan Timur 56', 'Monas', 'Gedung MPR'], 'correct' => 1],
            ['question' => 'Bhineka Tunggal Ika artinya?', 'options' => ['Berbeda-beda tetapi tetap satu', 'Satu untuk semua', 'Bersatu kita teguh', 'Gotong royong'], 'correct' => 0],
            ['question' => 'Pahlawan nasional yang dijuluki Bapak Pendidikan adalah?', 'options' => ['Ki Hajar Dewantara', 'R.A. Kartini', 'Cut Nyak Dien', 'Diponegoro'], 'correct' => 0],
            ['question' => 'Candi Borobudur terletak di provinsi?', 'options' => ['Jawa Timur', 'Jawa Tengah', 'Jawa Barat', 'DI Yogyakarta'], 'correct' => 1],
        ];

        foreach ($questions1 as $index => $questionData) {
            $question = TryoutQuestion::create([
                'tryout_package_id' => $package1->id,
                'question_text' => $questionData['question'],
                'question_type' => 'multiple_choice',
                'order_number' => $index + 1,
                'points' => 5,
            ]);

            foreach ($questionData['options'] as $optionIndex => $optionText) {
                TryoutQuestionOption::create([
                    'tryout_question_id' => $question->id,
                    'option_text' => $optionText,
                    'is_correct' => $optionIndex === $questionData['correct'],
                    'order_number' => $optionIndex + 1,
                ]);
            }
        }

        // Paket Try Out 2
        $package2 = TryoutPackage::create([
            'title' => 'Try Out UTBK 2025 - Paket 2',
            'description' => 'Paket try out kedua untuk persiapan UTBK 2025 dengan soal-soal matematika dan sains dasar.',
            'duration_minutes' => 120,
            'passing_grade' => 75,
            'is_active' => true,
        ]);

        // Soal untuk Paket 2
        $questions2 = [
            ['question' => 'Berapa hasil dari 15 + 25?', 'options' => ['35', '40', '45', '50'], 'correct' => 1],
            ['question' => 'Planet terdekat dengan matahari adalah?', 'options' => ['Venus', 'Merkurius', 'Mars', 'Bumi'], 'correct' => 1],
            ['question' => 'Berapa jumlah sisi pada segitiga?', 'options' => ['2', '3', '4', '5'], 'correct' => 1],
            ['question' => 'Air mendidih pada suhu?', 'options' => ['90°C', '95°C', '100°C', '105°C'], 'correct' => 2],
            ['question' => 'Rumus luas persegi adalah?', 'options' => ['s × s', '2 × s', 's + s', 's ÷ 2'], 'correct' => 0],
            ['question' => 'Organ tubuh yang berfungsi memompa darah adalah?', 'options' => ['Paru-paru', 'Hati', 'Jantung', 'Ginjal'], 'correct' => 2],
            ['question' => 'Berapa hasil dari 8 × 7?', 'options' => ['54', '56', '58', '60'], 'correct' => 1],
            ['question' => 'Gas yang paling banyak di atmosfer adalah?', 'options' => ['Oksigen', 'Nitrogen', 'Karbon dioksida', 'Hidrogen'], 'correct' => 1],
            ['question' => 'Berapa detik dalam 1 menit?', 'options' => ['50', '60', '70', '80'], 'correct' => 1],
            ['question' => 'Proses fotosintesis terjadi pada?', 'options' => ['Akar', 'Batang', 'Daun', 'Bunga'], 'correct' => 2],
            ['question' => 'Berapa hasil dari 100 ÷ 4?', 'options' => ['20', '25', '30', '35'], 'correct' => 1],
            ['question' => 'Satuan untuk mengukur panjang adalah?', 'options' => ['Kilogram', 'Meter', 'Liter', 'Detik'], 'correct' => 1],
            ['question' => 'Berapa hari dalam 1 minggu?', 'options' => ['5', '6', '7', '8'], 'correct' => 2],
            ['question' => 'Hewan yang hidup di dua alam disebut?', 'options' => ['Mamalia', 'Reptil', 'Amfibi', 'Aves'], 'correct' => 2],
            ['question' => 'Berapa hasil dari 12²?', 'options' => ['124', '144', '164', '184'], 'correct' => 1],
            ['question' => 'Alat untuk mengukur suhu adalah?', 'options' => ['Barometer', 'Termometer', 'Higrometer', 'Anemometer'], 'correct' => 1],
            ['question' => 'Berapa bulan dalam 1 tahun?', 'options' => ['10', '11', '12', '13'], 'correct' => 2],
            ['question' => 'Bagian tumbuhan yang berfungsi menyerap air adalah?', 'options' => ['Daun', 'Batang', 'Akar', 'Bunga'], 'correct' => 2],
            ['question' => 'Berapa hasil dari 45 - 18?', 'options' => ['25', '27', '29', '31'], 'correct' => 1],
            ['question' => 'Energi yang dihasilkan matahari adalah?', 'options' => ['Energi kimia', 'Energi listrik', 'Energi panas', 'Energi mekanik'], 'correct' => 2],
        ];

        foreach ($questions2 as $index => $questionData) {
            $question = TryoutQuestion::create([
                'tryout_package_id' => $package2->id,
                'question_text' => $questionData['question'],
                'question_type' => 'multiple_choice',
                'order_number' => $index + 1,
                'points' => 5,
            ]);

            foreach ($questionData['options'] as $optionIndex => $optionText) {
                TryoutQuestionOption::create([
                    'tryout_question_id' => $question->id,
                    'option_text' => $optionText,
                    'is_correct' => $optionIndex === $questionData['correct'],
                    'order_number' => $optionIndex + 1,
                ]);
            }
        }
    }
}