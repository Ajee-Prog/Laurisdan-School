<!DOCTYPE html>
<html>
<head>
    <title>Student Result</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  {{-- <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet" type="text/css"> --}}


    <style>
        body { font-family: Arial, sans-serif; margin: 0;
            padding: 0; }
        .container { width: 90%; margin: auto; }

        h2, h4, h5, h6 {
            text-align: center;
            margin: 2px 0;
        }

        h2 { font-size: 16px; font-weight: bold; }
        h5 { font-size: 12px; font-weight: bold; }
        h6 { font-size: 10px; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            margin-bottom: 4px !important;
        }

        table, th, td {
            border: 1px solid black !important;
        }

        th, td {
            padding: 3px 5px !important;
            font-size: 10.5px;
            text-align: center;
            line-height: 1.15;
        }

        .no-border, .no-border td, .no-border th {
            border: none !important;
            text-align: left;
        }

        .print-btn {
            margin: 8px;
        }
        /* STRICT SINGLE-PAGE PRINT RULES */
        @page {
            size: A4 portrait;
            margin: 6mm;
        }

        @media print {
            html, body {
                width: 210mm;
                height: 297mm;
                margin: 0 !important;
                padding: 0 !important;
                overflow: hidden;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-btn {
                display: none !important;
            }

            .container-fluid {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
            }

            .card {
                border: 1px solid #000 !important;
                box-shadow: none !important;
                margin-bottom: 4px !important;
            }

            .card-body {
                padding: 4px 6px !important;
            }

            .school-logo {
                width: 45px !important;
                height: 45px !important;
            }

            h2 { font-size: 14px !important; }
            h5 { font-size: 10.5px !important; padding: 2px 0 !important; }
            h6 { font-size: 8.5px !important; }

            section {
                margin-top: 4px !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
                page-break-inside: avoid;
            }

            table {
                font-size: 8.5pt !important;
                margin-top: 2px !important;
                margin-bottom: 2px !important;
                page-break-inside: avoid;
            }

            th, td {
                padding: 2px 3px !important;
                font-size: 8.5px !important;
                line-height: 1.1 !important;
            }

            .signature-box {
                margin-top: 10px !important;
            }


        }
    </style>
</head>

<body>

<div class=" container-fluid container-fluid">

<button onclick="window.print()" class="btn btn-primary btn-sm print-btn">Print</button>



{{-- Test the Original Result --}}
    <div class="card shadow-sm mb-2">
        <div class="row align-items-center justify-content-center g-0" style=" align-items: center; justify-content: center; ">
            <div class="col-2 text-center">
                <img src="{{asset('assets/images/laurisdanLogo1.jpg')}}"  style="width: 55px; height: 55px; " alt="">
            </div>
            {{-- 8 section long --}}
            <div class="col-8">

                <div class="card-body py-1">

                    <h2 > LAURISDAN NURSERY AND PRIMARY SCHOOL </h2>
                    <h6> ENGR. AWANBI BENSON STREET, OFFIRAN, ONOSA, IBEJU-LEKKI LGA, LAGOS.</h6>
                    <h6> TEL: 09034345478, 07088800744. EMAIL: laurisdannpschool@gmail.com</h6>


                    @if(Route::has('student.profile'))
                        <a href="{{ route('student.profile') }}" class="btn btn-info btn-sm">View Full Profile</a>
                    @endif
                </div>

            </div>
        </div>

</div>

<!--this below php is to replace all the joint php-->

{{--
@php
        $firstTermResults = $groupedResults->first(
            fn($items) => strcasecmp(optional($items->first()->term)->name ?? '', 'First Term') === 0
        ) ?? collect();

        $secondTermResults = $groupedResults->first(
            fn($items) => strcasecmp(optional($items->first()->term)->name ?? '', 'Second Term') === 0
        ) ?? collect();

        $thirdTermResults = $groupedResults->first(
            fn($items) => strcasecmp(optional($items->first()->term)->name ?? '', 'Third Term') === 0
        ) ?? collect();

        // Active term (latest term that has records)

        $activeTermResults = $thirdTermResults->isNotEmpty()
            ? $thirdTermResults
            : ($secondTermResults->isNotEmpty() ? $secondTermResults : $firstTermResults);

            $activeTermName = strtoupper(optional(optional($activeTermResults->first())->term)->name ?? 'THIRD TERM');
        $shortTermName  = trim(str_replace('TERM', '', $activeTermName)) ?: $activeTermName;

            // Collect all unique subjects across all terms
            $allResultsBySubject = $groupedResults->flatten()->groupBy('subject_id');

            // Overall Term Marks Summary (based on active term)

        $totalObtainable = $activeTermResults->count() * 100;
        $totalObtained   = $activeTermResults->sum('total');
        $overallPercent  = $totalObtainable > 0 ? round(($totalObtained / $totalObtainable) * 100, 2) : 0;

        if ($overallPercent >= 90) $overallGrade = 'A';
        elseif ($overallPercent >= 70) $overallGrade = 'B';
        elseif ($overallPercent >= 60) $overallGrade = 'C';
        elseif ($overallPercent >= 50) $overallGrade = 'D';

        else $overallGrade = 'NI';

        // Find the row in the active term that holds psychomotor or comments
        $remarkRow = $activeTermResults->first(function ($item) {
            return !empty($item->psychomotor)
                || !empty($item->teacher_comment)
                || !empty($item->head_school_comment);
        }) ?? $activeTermResults->first();

        $rawPsycho = $remarkRow->psychomotor ?? '';
        $decodedTraits = is_array($rawPsycho)
            ? $rawPsycho
            : (is_string($rawPsycho) ? json_decode($rawPsycho, true) : null);

        $traitMap = [
            'honesty'             => 'Honesty',
            'sports_and_games'    => 'Sports and Games',
            'punctuality'         => 'Punctuality',
            'neatness'            => 'Neatness',
            'attentiveness'       => 'Attentiveness',
            'cooperation'         => 'Cooperation',
            'leadership_traits'   => 'Leadership Traits',
            'emotional_stability' => 'Emotional Stability',
        ];

        $allResultsBySubject = $groupedResults->flatten()->groupBy('subject_id');
    @endphp

    @if($activeTermResults->isEmpty())
        <div class="alert alert-warning text-center">No results available.</div>
    @else
--}}
<!--++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++-->
<section class="mt-4 mx-2">
    @forelse($groupedResults as $termId => $termResults)
        <div class="row">
            <div class="col-9">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        {{--<h3 class="bordered" style="border: 1px solid black">FIRST TERM</h3>--}}
                        <tr>
                            <th>NAMES</th>
                            <th> {{ strtoupper($student->last_name) ?? '-' }} {{ strtoupper($student->first_name) ?? '-' }}  {{ strtoupper($student->middle_name) ?? '-' }}</th>
                            <th>TERM</th>
                            <th>{{ strtoupper(optional($termResults->first()->term)->name) ?? 'No Term Name' }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><b>CLASS</b></td>
                            <td>{{ $student->class->name ?? '-' }}</td>
                            <td></td>
                            <td><b> TIME SCHOOL OPENED</b></td>
                            <td>{{ $student->school_open ?? '**110*' }}</td>
                        </tr>
                        <tr>
                            <td><b>DATE OF BIRTH</b></td>
                            <td>{{ $student->date_of_birth ?? '-' }}</td>
                            <td></td>
                            <td><b> TIME PRESENT</b></td>
                            <td>{{ $student->student_present ?? '**110*' }}</td>
                        </tr>
                        <tr>
                            <td><b>GENDER</b></td>
                            <td>{{ strtoupper($student->gender) ?? '-' }}</td>
                            <td><b> WEIGHT</b></td>
                            <td>{{ $student->weight ?? '54' }}KG</td>
                            <td>TIME ABSENT</td>
                        </tr>
                        <tr>
                            <td><b>SESSION</b></td>
                            <td>{{$termResults->first()->session->name ?? '-'}}</td>
                            <td><b> HEIGHT</b></td>
                            <td>{{ $student->height ?? '**5FT 3 INCH*' }}</td>
                            <td>{{ $student->student_absent ?? '**NIL*' }}</td>
                        </tr>
                    </tbody>
                </table>
                <h3 class="bordered text-center" style="border: 1px solid black; font-weight:bold; justify-content:center; margin-left: 30%; margin-top:0%">END OF TERM REPORT</h3>
            </div>
            {{-- Second Table start here --}}
            <div class="col-3">
                @php
                    $totalObtainable = $termResults->count() * 100;
                    $totalObtained   = $termResults->sum('total');
                    $overallPercent  = $totalObtainable > 0 ? round(($totalObtained / $totalObtainable) * 100, 2) : 0;

                    if ($overallPercent >= 90) $overallGrade = 'A';
                    elseif ($overallPercent >= 70) $overallGrade = 'B';
                    elseif ($overallPercent >= 60) $overallGrade = 'C';
                    elseif ($overallPercent >= 50) $overallGrade = 'D';
                    elseif ($overallPercent >= 40) $overallGrade = 'E';
                    else $overallGrade = 'NI';
                @endphp
                <table class="table table-bordered">
                    <thead class="table-dark">
                        {{--<h3 class="bordered" style="border: 1px solid black">SECOND TERM</h3>--}}
                        <tr>
                            <th>MARKS OBTAINABLE</th>
                           {{-- <!--<th>{{ $termResults->first()->marks_obtainable ?? "**5100*"}}</th>--> --}}
                           <th>{{ $totalObtainable ?? "**5100*"}}</th>
                            {{-- <th>1st Term Exam (60)</th>
                            <th>% Marks obtain</th>
                            <th>Grade</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @foreach ($subjects as $key => $subject) --}}

                        <tr>
                            <td>MARKS OBTAINABLE</td>
                            <td>{{ $totalObtainable ?? "**5100*"}}</td>
                            {{-- <td>exam_score</td>
                            <td>score</td>
                            <td>
                                Grading

                            </td> --}}
                        </tr>
                        <tr>
                            <td>MARKS OBTAINED</td>
                            <td>{{ $totalObtained ?? "**3318*"}}</td>

                        </tr>
                        <tr>
                            <td>PERCENTAGE</td>
                            <td>{{ $overallPercent ?? "**NIL*"}}%</td>

                        </tr>
                        <tr>
                            <td>OVERALL GRADE</td>
                            <td>{{$overallGrade  ?? "**NIL*"}}</td>

                        </tr>

                        {{-- @endforeach --}}
                    </tbody>
                    <tbody>
                        {{-- @foreach ($subjects as $key => $subject)

                        <tr>
                            <td>$subject->subject</td>
                            <td>$subject->ca_score</td>
                            <td>$subject->exam_score</td>
                            <td>$subject->score</td>
                            <td>
                                @if ($subject->score >= 90 ?? )
                                A
                                @elseif ($subject->score >= 70 ?? )
                                B
                                @elseif ($subject->score >= 60 ?? )
                                C
                                @elseif ($subject->score >= 50 ?? )
                                D

                                @else
                                NI

                                @endif
                            </td>
                        </tr>

                        {{-- @endforeach --}}
                    </tbody>
                </table>
                @empty
                <p>No results available.</p>
            @endforelse
            </div>
        </div>
    </section>


    {{-- New ends here --}}


{{-- -----------------End of Working fine well-------------- --}}


<section class="mt-4">
    @forelse($groupedResults as $termId => $termResults)



        <div class="row">
            @if ($termResults->first()->term->name === 'First Term' || $termResults->first()->term->name === 'First term')


            <div class="col-6">

                {{-- <h4>{{ $termResults->first()->term->name ?? 'Term' }}</h4> --}}
                <table class="table table-bordered">

                    <thead class="table-dark">

                        {{-- <h3 class="bordered" style="border: 1px solid black">FIRST TERM</h3> --}}
                        <h3 class="bordered text-center" style="border: 1px solid black">{{ strtoupper(optional($termResults->first()->term)->name) ?? 'No Term Name' }}</h3>
                        <tr>
                            <th>SUBJECTS</th>
                            <th>1st Term C/A(40)</th>
                            <th>1st Term Exam (60)</th>
                            <th>% Marks obtain</th>
                            <th>Grade</th>
                        </tr>


                    </thead>
                    <tbody>


                        @foreach($termResults as $result)
                        <tr>
                            <td>{{ $result->subject->name ?? '-' }}</td>
                            <td>{{ $result->test_score }}</td>
                            <td>{{ ($result->exam_score ?? 0) + ($result->theory_written_score ?? 0) }}</td>
                            <td><strong>{{ $result->total ?? 0 }}</strong></td>
                            <td>
                               {{ $result->grade ?? '-'}}

                            </td>
                        </tr>
                        @endforeach


                    </tbody>
                </table>

            </div>
            {{-- Second Table start here --}}

            @elseif ($termResults->first()->term->name === 'Second Term')

            <div class="col-6">
                <!--@elseif ($termResults->first()->term->name === 'Second Term')-->
                <table class="table table-bordered">
                    <thead class="table-dark">
                        {{-- <h3 class="bordered" style="border: 1px solid black">SECOND TERM</h3> --}}
                        <h3 class="bordered text-center" style="border: 1px solid black">{{ strtoupper(optional($termResults->first()->term)->name) ?? 'No Term Name' }}</h3>


                        <tr>
                            <th>SUBJECTS</th>
                            <th>2nd Term C/A(40)</th>
                            <th>2nd Term Exam (60)</th>
                            <th>% Marks obtain</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @foreach($results as $result) --}}
                        @foreach($termResults as $result)
                        <tr>
                            <td>{{ $result->subject->name ?? '-' }}</td>
                            <td>{{ $result->test_score }}</td>
                            <td>{{ ($result->exam_score ?? 0) + ($result->theory_written_score ?? 0) }}</td>
                            <td><strong>{{ $result->total ?? 0 }}</strong></td>
                            <td>
                               {{ $result->grade ?? '-' }}

                            </td>
                        </tr>
                        @endforeach

                        {{-- @endforeach --}}
                    </tbody>

                </table>
            </div>
            @else
                        <tr>
                            <td colspan="5" class="text-danger text-center">
                                No results found
                            </td>
                        </tr>
            @endif
            @empty
                        <tr>
                            <td colspan="5" class="text-danger text-center">
                                No results found
                            </td>
                        </tr>
        </div>
        @endforelse
    </section>
    {{-- Third Term result section --}}

    {{--<!--@if ($termResults->first()->term->name === 'Third Term')--> --}}
    <section class="mt-4">
        <div class="container-fluid">
            <div class="row">
            <div class="col-12">
                @forelse($groupedResults as $termId => $termResults)
                @if ($termResults->first()->term->name === 'Third Term')

                @php
                    // Flatten all terms so we can look up 1st, 2nd, and 3rd term scores per subject
                    $allResultsBySubject = $groupedResults->flatten()->groupBy('subject_id');
                @endphp
                    <table class="table table-bordered">
                    <thead class="table-dark">

                        {{--<h3 class="bordered" style="border: 1px solid black">---THIRD TERM</h3>--}}
                        <h3 class="bordered text-center" style="border: 1px solid black">{{ strtoupper(optional($termResults->first()->term)->name) ?? 'No Term Name' }}</h3>

                        <tr>
                            <th>SUBJECTS</th>
                            <th>1st Term C/A(40)</th>
                            <th>1st Term Exam (60)</th>
                            <th>% Marks obtain</th>
                            <th>Grade</th>

                            <th>2nd Term C/A(40)</th>
                            <th>2nd Term Exam (60)</th>
                            <th>% Marks obtain</th>
                            <th>Grade</th>

                            <th>3rd Term C/A(40)</th>
                            <th>3rd Term Exam (60)</th>
                            <th>% Marks obtain</th>
                            <th>Total Score</th>
                            <th>Ave. Score</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($termResults as $result)
                        @php
                            $subjectRecords = $allResultsBySubject->get($result->subject_id, collect());
                            $first  = $subjectRecords->first(fn($r) => strcasecmp($r->term->name ?? '', 'First Term') === 0);
                            $second = $subjectRecords->first(fn($r) => strcasecmp($r->term->name ?? '', 'Second Term') === 0);
                            $third  = $result;

                            $alltotal = ($first->total ?? 0) + ($second->total ?? 0) + ($third->total ?? 0);
                            $termsCount = ($first ? 1 : 0) + ($second ? 1 : 0) + ($third ? 1 : 0);
                            $average = $termsCount > 0 ? $alltotal / $termsCount : 0;
                        @endphp

            <tr>
                <td>{{ $result->subject->name ?? '-' }}</td>

                {{-- 1st Term --}}
                <td>{{ $first->test_score ?? '-' }}</td>
                <td>{{ ($first->exam_score ?? 0) + ($first->theory_written_score ?? 0) }}</td>

                <td>{{ $first->total ?? '-' }}</td>
                <td>{{ $first->grade ?? '-' }}</td>

                {{-- 2nd Term --}}
                <td>{{ $second->test_score ?? '-' }}</td>
                <td>{{ ($second->exam_score ?? 0) + ($second->theory_written_score ?? 0) }}</td>

                <td>{{ $second->total ?? '-' }}</td>
                <td>{{ $second->grade ?? '-' }}</td>

                {{-- 3rd Term & Cumulative --}}
                <td>{{ $third->test_score ?? '-' }}</td>
                <td>{{ ($third->exam_score ?? 0) + ($third->theory_written_score ?? 0) }}</td>

                <td><strong>{{ $third->total ?? '-' }}</strong></td>
                <td><strong>{{ $alltotal }}</strong></td>
                <td>{{ number_format($average, 2) }}</td>
                <td>{{ $third->grade ?? 'NI' }}</td>
            </tr>
        @endforeach
                        {{-- <!-- ______________________________________--> --}}

                    {{-- @endforelse --}}
                    </tbody>
                </table>
                @endif
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-danger">
                            No results found
                        </td>
                    </tr>
                @endforelse
            </div>
        </div>
        </div>
    </section>
   {{-- <!--@endif--> --}}
    {{-- AFFECTIVE & PSYCHOMOTOR GRADE KEY/ GRADING SYSTEM --}}
    <section>
        @forelse($groupedResults as $termId => $termResults)

        {{-- AFFECTIVE & PSYCHOMOTOR --}}
        {{-- <!--<table>-->
        <!--    @php $summaryRow = $termResults->firstWhere('teacher_comment', '!=', null) ?? $termResults->first(); @endphp-->
        <!--    <thead>-->
        <!--        <tr>-->
        <!--            <th>Affective</th>-->
        <!--            <th>Psychomotor</th>-->
        <!--        </tr>-->
        <!--    </thead>-->

        <!--    <tbody>-->
        <!--        <tr>-->
        <!--            <td>{{ $summaryRow->affective ?? '-' }}</td>-->
        <!--            <td>{{ $summaryRow->psychomotor ?? '-' }}</td>-->
        <!--        </tr>-->
        <!--    </tbody>-->
        <!--</table>--> --}}

         @php

            $remarkRow = $termResults->first(function ($item) {
                return !empty($item->psychomotor)
                    || !empty($item->teacher_comment)
                    || !empty($item->head_school_comment);
            }) ?? $termResults->first();


            $rawPsycho = $remarkRow->psychomotor ?? '';
            $decodedTraits = is_string($rawPsycho) ? json_decode($rawPsycho, true) : null;

            $traitMap = [
                'honesty'             => 'Honesty',
                'sports_and_games'    => 'Sports and Games',
                'punctuality'         => 'Punctuality',
                'neatness'            => 'Neatness',
                'attentiveness'       => 'Attentiveness',
                'cooperation'         => 'Cooperation',
                'leadership_traits'   => 'Leadership Traits',
                'emotional_stability' => 'Emotional Stability',
            ];
        @endphp

        <div class="middle-grid row justify-content-between">
            {{-- Left: Affective and Psychomotor Domain --}}
            <div class="domain-col col-5">
                <table>
                    <thead>
                        <tr>
                            <th colspan="6" class="shade text-center">AFFECTIVE AND PSYCHOMOTOR DOMAIN</th>
                        </tr>
                        <tr>
                            <th class="shade text-left" style="width: 45%;">EFFORTS</th>
                            <th class="shade text-center" style="width: 11%;">1</th>
                            <th class="shade text-center" style="width: 11%;">2</th>
                            <th class="shade text-center" style="width: 11%;">3</th>
                            <th class="shade text-center" style="width: 11%;">4</th>
                            <th class="shade text-center" style="width: 11%;">5</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($traitMap as $key => $label)
                            @php
                                $val = is_array($decodedTraits)
                                    ? ($decodedTraits[$key] ?? '')
                                    : (string) $rawPsycho;
                            @endphp
                            <tr>
                                <td class="shade-light text-left fw-bold">{{ $label }}</td>
                                <td class="text-center fw-bold">{!! $val == '1' ? '&#10003;' : '' !!}</td>
                                <td class="text-center fw-bold">{!! $val == '2' ? '&#10003;' : '' !!}</td>
                                <td class="text-center fw-bold">{!! $val == '3' ? '&#10003;' : '' !!}</td>
                                <td class="text-center fw-bold">{!! $val == '4' ? '&#10003;' : '' !!}</td>
                                <td class="text-center fw-bold">{!! $val == '5' ? '&#10003;' : '' !!}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Right: Grade Key / Grading System --}}
            <div class="gradekey-col col-4 mr-1 pr-1">
                <table>
                    <thead>
                        <tr>
                            <th colspan="4" class="shade text-center">GRADE KEY/GRADING SYSTEM</th>
                        </tr>
                        <tr>
                            <th class="shade text-center">MARKS</th>
                            <th class="shade text-center">PERFORMANCE</th>
                            <th class="shade text-center">EFFORTS</th>
                            <th class="shade text-center">DESCRIPTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="shade-light text-center fw-bold">90 - 100</td>
                            <td class="text-center fw-bold">A</td>
                            <td class="text-center fw-bold">1</td>
                            <td class="shade-light text-center fw-bold">EXCELLENT</td>
                        </tr>
                        <tr>
                            <td class="shade-light text-center fw-bold">70 - 89</td>
                            <td class="text-center fw-bold">B</td>
                            <td class="text-center fw-bold">2</td>
                            <td class="shade-light text-center fw-bold">VERY GOOD</td>
                        </tr>
                        <tr>
                            <td class="shade-light text-center fw-bold">60 - 69</td>
                            <td class="text-center fw-bold">C</td>
                            <td class="text-center fw-bold">3</td>
                            <td class="shade-light text-center fw-bold">GOOD</td>
                        </tr>
                        <tr>
                            <td class="shade-light text-center fw-bold">50 - 59</td>
                            <td class="text-center fw-bold">D</td>
                            <td class="text-center fw-bold">4</td>
                            <td class="shade-light text-center fw-bold">SATISFACTORY</td>
                        </tr>
                        <tr>
                            <td class="shade-light text-center fw-bold">Below 49</td>
                            <td class="text-center fw-bold">NI</td>
                            <td class="text-center fw-bold">5</td>
                            <td class="shade-light text-center fw-bold" style="font-size: 7.5px;">NEED IMPROVEMENT</td>
                        </tr>
                        <tr>
                            <td class="shade-light text-center fw-bold">N/A</td>
                            <td class="text-center"></td>
                            <td class="text-center"></td>
                            <td class="shade-light text-center fw-bold" style="font-size: 7.5px;">NOT APPLICABLE</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TEACHER COMMENT --}}
        <table>
            <tr>
                <td><strong>Class Teacher Comment:</strong></td>
                <!--<td>{{ $summaryRow->teacher_comment ?? '-'  }}</td>-->
                <td>{{ $remarkRow->teacher_comment ?? '-'  }}</td>

            </tr>

            <tr>
                <td style="width: 24%; text-align: left;"><strong>Head of School Comment:</strong></td>
                <td style="text-align: left;">{{ $remarkRow->head_school_comment ?? '-' }}</td>
            </tr>

        </table>

        <br><br>

        {{-- SIGNATURE --}}
        <table class="no-border mt-2">
            <tr>
                <td><strong>CLASS TEACHER:</strong> ______________</td>
                <td><strong>HEAD OF SCHOOL:</strong> __________________</td>
            </tr>
        </table>
            @empty
                <p>No results available.</p>
            @endforelse

    </section>
    {{-- Third Term result secti ends here --}}
    <!--+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++-->

{{-- Testing Original ends here --}}

</body>
</html>
{{-- Another new one ends --}}
