<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Card · {{ $student->fullName() }} · {{ $term->name }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Times New Roman', Times, serif;
            font-size: 9pt;
            color: #000;
            background: #fff;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .page {
            width: 210mm;
            min-height: 297mm;
            padding: 8mm 10mm;
            position: relative;
        }

        /* ── Section 1: Bilingual ministry header ──────────────────── */
        .ministry-header {
            display: flex;
            justify-content: space-between;
            font-size: 7.5pt;
            text-align: center;
            line-height: 1.3;
            margin-bottom: 3mm;
        }
        .ministry-header > div {
            flex: 1;
            padding: 0 3mm;
        }
        .ministry-header strong { font-weight: bold; }

        /* ── Section 2: School identity ────────────────────────────── */
        .school-identity {
            text-align: center;
            border-bottom: 2px solid #061B33;
            padding-bottom: 3mm;
            margin-bottom: 4mm;
            position: relative;
        }
        .school-identity .logo {
            position: absolute;
            left: 0; top: 0;
            width: 18mm; height: 18mm;
            object-fit: contain;
        }
        .school-name {
            font-size: 16pt;
            font-weight: bold;
            color: #1E5BA8;
            letter-spacing: 0.3mm;
            margin-bottom: 1mm;
        }
        .school-motto {
            font-style: italic;
            font-size: 9pt;
            color: #444;
            margin-bottom: 1mm;
        }
        .school-address {
            font-size: 8pt;
            color: #333;
        }

        /* Document title */
        .doc-title {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            text-transform: uppercase;
            background: #061B33;
            color: white;
            padding: 1.5mm 0;
            margin-bottom: 4mm;
            letter-spacing: 0.5mm;
        }

        /* ── Section 3: Student info ───────────────────────────────── */
        .student-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            row-gap: 1.2mm;
            column-gap: 6mm;
            margin-bottom: 4mm;
            font-size: 9pt;
        }
        .student-info .field { display: flex; }
        .student-info .field strong { min-width: 30mm; }

        /* ── Section 4: Subjects table ─────────────────────────────── */
        .subjects-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-bottom: 0;
        }
        .subjects-table th, .subjects-table td {
            border: 1px solid #061B33;
            padding: 1.2mm 2mm;
            vertical-align: middle;
        }
        .subjects-table th {
            background: #061B33;
            color: white;
            font-weight: bold;
            font-size: 8pt;
            text-align: center;
            text-transform: uppercase;
        }
        .subjects-table td.center { text-align: center; }
        .subjects-table .row-fail {
            background-color: #FCE4E4;
        }
        .subjects-table .row-fail td {
            color: #6e1212;
        }
        .subjects-table .subject-name {
            font-weight: 600;
        }
        .subjects-table .subject-code {
            font-size: 7pt;
            color: #555;
            font-weight: normal;
        }
        .row-fail .subject-code { color: #8a3a3a; }
        .remark-pill {
            display: inline-block;
            font-weight: bold;
            font-size: 8pt;
            padding: 0.5mm 2mm;
            border-radius: 2mm;
        }
        .pill-pass { background: #D5EAD8; color: #15532A; }
        .pill-fail { background: #F5C6C6; color: #6e1212; }

        /* ── Section 5: Grand total band ───────────────────────────── */
        .grand-total-band {
            background: #1E5BA8;
            color: white;
            padding: 2.5mm 4mm;
            display: flex;
            justify-content: space-between;
            font-size: 10pt;
            font-weight: bold;
            margin-top: 0;
        }
        .grand-total-band .label {
            font-weight: normal;
            font-size: 8.5pt;
            text-transform: uppercase;
            opacity: 0.9;
            display: block;
        }
        .grand-total-band .value {
            font-size: 11pt;
            font-weight: bold;
        }

        /* ── Section 6: Performance + Conduct ──────────────────────── */
        .performance-conduct {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4mm;
            margin: 4mm 0;
        }
        .panel {
            border: 1px solid #061B33;
            padding: 2.5mm 3mm;
            font-size: 9pt;
        }
        .panel h4 {
            margin: 0 0 2mm 0;
            font-size: 9.5pt;
            text-transform: uppercase;
            letter-spacing: 0.2mm;
            color: #1E5BA8;
            border-bottom: 1px solid #ccc;
            padding-bottom: 1mm;
        }
        .panel .row {
            display: flex;
            justify-content: space-between;
            padding: 0.5mm 0;
        }
        .conduct-checks {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1mm 4mm;
        }
        .conduct-checks .check-row {
            display: flex;
            align-items: center;
            gap: 2mm;
        }
        .conduct-checks .checkbox {
            display: inline-block;
            width: 4mm;
            height: 4mm;
            border: 1.5px solid #061B33;
            position: relative;
            flex-shrink: 0;
        }
        .conduct-checks .checkbox.checked::after {
            content: "✓";
            position: absolute;
            top: -1.8mm;
            left: 0.2mm;
            font-weight: bold;
            font-size: 6mm;
            color: #1E5BA8;
            line-height: 1;
        }

        /* ── Section 7: Principal remark + signatures ──────────────── */
        .principal-remark-block h4 {
            margin: 0 0 1.5mm 0;
            font-size: 9.5pt;
            text-transform: uppercase;
            color: #1E5BA8;
        }
        .principal-remark-box {
            border: 1px solid #061B33;
            padding: 3mm;
            min-height: 18mm;
            font-size: 9.5pt;
            font-style: italic;
            line-height: 1.5;
        }
        .signatures {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 6mm;
            text-align: center;
            font-size: 8.5pt;
            margin-top: 8mm;
        }
        .signature-cell {
            border-top: 1px solid #061B33;
            padding-top: 1mm;
        }
        .signature-cell .label {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8pt;
        }
        .signature-cell .name {
            font-size: 8pt;
            color: #555;
            margin-top: 0.5mm;
        }

        /* ── Section 8: Footer ─────────────────────────────────────── */
        .footer {
            position: absolute;
            bottom: 4mm;
            left: 10mm;
            right: 10mm;
            display: flex;
            justify-content: space-between;
            font-size: 6.5pt;
            color: #888;
            border-top: 1px solid #ccc;
            padding-top: 1.5mm;
        }
    </style>
</head>
<body>
<div class="page">

    {{-- Section 1: Bilingual ministry header --}}
    <div class="ministry-header">
        <div>
            <strong>REPUBLIC OF CAMEROON</strong><br>
            Peace - Work - Fatherland<br>
            MINISTRY OF SECONDARY EDUCATION
        </div>
        <div>
            <strong>RÉPUBLIQUE DU CAMEROUN</strong><br>
            Paix - Travail - Patrie<br>
            MINISTÈRE DES ENSEIGNEMENTS SECONDAIRES
        </div>
    </div>

    {{-- Section 2: School identity --}}
    <div class="school-identity">
        @if ($school->logo_path)
            <img class="logo" src="{{ public_path('storage/'.$school->logo_path) }}" alt="" />
        @endif
        <div class="school-name">{{ strtoupper($school->name) }}</div>
        @if ($school->motto)
            <div class="school-motto">"{{ $school->motto }}"</div>
        @endif
        <div class="school-address">
            @if ($school->address) {{ $school->address }} @endif
            @if ($school->phone) · Tel: {{ $school->phone }} @endif
            @if ($school->email) · {{ $school->email }} @endif
            @if ($school->region) · {{ $school->region }} REGION @endif
        </div>
    </div>

    <div class="doc-title">
        Term Report · {{ $term->name }} · {{ $academicYear->label }}
    </div>

    {{-- Section 3: Student info --}}
    <div class="student-info">
        <div class="field">
            <strong>{{ $student->gender === 'female' ? 'Ms.' : 'Mr.' }}</strong>
            <span>{{ strtoupper($student->last_name) }} {{ $student->first_name }}</span>
        </div>
        <div class="field">
            <strong>Class:</strong>
            <span>{{ $level->name }} — {{ $classSection->name }}</span>
        </div>
        <div class="field">
            <strong>Matricule:</strong>
            <span>{{ $student->matricule }}</span>
        </div>
        <div class="field">
            <strong>Date of Birth:</strong>
            <span>{{ $student->date_of_birth?->format('d M Y') ?? '—' }}</span>
        </div>
        @if ($classSection->exam_center)
            <div class="field">
                <strong>Exam Center:</strong>
                <span>{{ $classSection->exam_center }}</span>
            </div>
        @endif
        @if ($nextTermDate)
            <div class="field">
                <strong>Next Term Begins:</strong>
                <span>{{ \Carbon\Carbon::parse($nextTermDate)->format('d M Y') }}</span>
            </div>
        @endif
    </div>

    {{-- Section 4: Subjects table --}}
    <table class="subjects-table">
        <thead>
            <tr>
                <th style="width: 28%; text-align: left;">Subject</th>
                <th style="width: 8%;">Coef</th>
                <th style="width: 13%;">{{ $term->sequenceLabel() }}</th>
                <th style="width: 13%;">{{ $term->examinationLabel() }}</th>
                <th style="width: 10%;">Total</th>
                <th style="width: 10%;">Avg/20</th>
                <th style="width: 18%;">Remark</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($report->subjectGrades as $sg)
                <tr class="@if ($sg->isPassing === false) row-fail @endif">
                    <td>
                        <span class="subject-name">{{ $sg->subjectName }}</span>
                        @if ($sg->subjectCode)
                            <span class="subject-code">({{ $sg->subjectCode }})</span>
                        @endif
                    </td>
                    <td class="center">{{ $sg->coefficient }}</td>
                    <td class="center">
                        {{ $sg->sequenceScore !== null ? number_format($sg->sequenceScore, 2) : '—' }}
                    </td>
                    <td class="center">
                        {{ $sg->examinationScore !== null ? number_format($sg->examinationScore, 2) : '—' }}
                    </td>
                    <td class="center">
                        {{ $sg->isComplete() ? number_format($sg->weightedContribution(), 2) : '—' }}
                    </td>
                    <td class="center">
                        <strong>{{ $sg->average !== null ? number_format($sg->average, 2) : '—' }}</strong>
                    </td>
                    <td class="center">
                        @if ($sg->letter)
                            <span class="remark-pill {{ $sg->isPassing ? 'pill-pass' : 'pill-fail' }}">
                                {{ $sg->letter }}
                            </span>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Section 5: Grand total band --}}
    <div class="grand-total-band">
        <div>
            <span class="label">Grand Total</span>
            <span class="value">{{ number_format($report->grandTotal, 2) }}</span>
        </div>
        <div>
            <span class="label">Total Coef</span>
            <span class="value">{{ $report->totalEffectiveCoefficient }}</span>
        </div>
        <div>
            <span class="label">Avg/20</span>
            <span class="value">
                {{ $report->weightedAverage !== null ? number_format($report->weightedAverage, 2) : '—' }}
            </span>
        </div>
        <div>
            <span class="label">Position</span>
            <span class="value">
                {{ $rank ?? '—' }}{{ $rank !== null ? '/'.$rankedTotal : '' }}
            </span>
        </div>
    </div>

    {{-- Section 6: Performance Summary + Conduct --}}
    <div class="performance-conduct">
        <div class="panel">
            <h4>Performance Summary</h4>
            <div class="row">
                <span>Subjects Passed:</span>
                <strong>{{ $report->passedSubjects }} / {{ $report->totalSubjects }}</strong>
            </div>
            <div class="row">
                <span>Subjects Failed:</span>
                <strong>{{ $report->totalSubjects - $report->passedSubjects }}</strong>
            </div>
            <div class="row">
                <span>Class Average:</span>
                <strong>{{ $classAverage !== null ? number_format($classAverage, 2) : '—' }}/20</strong>
            </div>
            <div class="row">
                <span>Highest in Class:</span>
                <strong>{{ $highest !== null ? number_format($highest, 2) : '—' }}/20</strong>
            </div>
            <div class="row">
                <span>Class Size:</span>
                <strong>{{ $classTotal }}</strong>
            </div>
        </div>

        <div class="panel">
            <h4>Conduct &amp; Discipline</h4>
            <div class="conduct-checks">
                @foreach (['excellent' => 'Excellent', 'good' => 'Good', 'average' => 'Average', 'poor' => 'Poor'] as $key => $label)
                    <div class="check-row">
                        <span class="checkbox @if ($conduct?->conduct_rating === $key) checked @endif"></span>
                        <span>{{ $label }}</span>
                    </div>
                @endforeach
            </div>
            <div style="margin-top: 2mm;">
                <div class="row">
                    <span>Absences (hours):</span>
                    <strong>{{ $conduct?->absences_hours ?? 0 }}</strong>
                </div>
                <div class="row">
                    <span>Lateness:</span>
                    <strong>{{ $conduct?->lateness_count ?? 0 }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 7: Principal remark + signatures --}}
    <div class="principal-remark-block">
        <h4>Principal's Remark</h4>
        <div class="principal-remark-box">
            {{ $remark?->body ?? '' }}
        </div>
    </div>

    <div class="signatures">
        <div class="signature-cell">
            <div class="label">Principal</div>
            <div class="name">{{ $school->principal_name ?? '' }}</div>
        </div>
        <div class="signature-cell">
            <div class="label">School Stamp</div>
        </div>
        <div class="signature-cell">
            <div class="label">Parent / Guardian</div>
        </div>
    </div>

    {{-- Section 8: Footer --}}
    <div class="footer">
        <span>Generated: {{ $generatedAt->format('d M Y, H:i') }}</span>
        <span>Powered by TMERC · {{ $school->name }}</span>
    </div>

</div>
</body>
</html>
