<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $package->title }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18pt;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0;
            font-size: 10pt;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 10pt;
        }
        .question-item {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .question-text {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .options-list {
            margin-left: 20px;
        }
        .option-item {
            margin-bottom: 5px;
        }
        .page-break {
            page-break-after: always;
        }
        .answer-key-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .answer-key-table th, .answer-key-table td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }
        .answer-key-table th {
            background-color: #f2f2f2;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 8pt;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PAKET TRY OUT ONLINE</h1>
        <p>{{ config('app.name', 'School Management System') }}</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="15%">Judul Paket</td>
            <td width="2%">:</td>
            <td><strong>{{ $package->title }}</strong></td>
        </tr>
        <tr>
            <td>Mata Pelajaran</td>
            <td>:</td>
            <td>{{ $package->subject->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Durasi</td>
            <td>:</td>
            <td>{{ $package->duration_minutes }} Menit</td>
        </tr>
    </table>

    <hr>

    @foreach($package->questions as $index => $question)
        <div class="question-item">
            <div class="question-text">
                {{ $index + 1 }}. {!! nl2br(e($question->question_text)) !!}
            </div>
            
            @if($question->question_image)
                <div style="margin: 10px 0;">
                    {{-- Path gambar harus sesuai dengan disk storage --}}
                    <img src="{{ public_path('storage/' . $question->question_image) }}" style="max-width: 100%; max-height: 250px;">
                </div>
            @endif

            <div class="options-list">
                @php $letters = range('A', 'Z'); @endphp
                @foreach($question->options as $optIndex => $option)
                    <div class="option-item">
                        {{ $letters[$optIndex] }}. {{ $option->option_text }}
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="page-break"></div>

    <div class="header">
        <h1>KUNCI JAWABAN</h1>
        <p>Paket: {{ $package->title }}</p>
    </div>

    <table class="answer-key-table">
        <thead>
            <tr>
                <th width="20%">No</th>
                <th width="80%">Jawaban Benar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($package->questions as $index => $question)
                @php
                    $correctOption = $question->options->where('is_correct', true)->first();
                    $correctIndex = $question->options->search($correctOption);
                    $correctLetter = ($correctIndex !== false) ? range('A', 'Z')[$correctIndex] : '-';
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $correctLetter }}</strong> ({{ $correctOption->option_text ?? 'N/A' }})</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh Sistem Tryout Online - {{ date('d/m/Y H:i') }}
    </div>
</body>
</html>
