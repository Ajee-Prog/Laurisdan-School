@php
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

<div class="middle-grid">
    {{-- Left: Affective and Psychomotor Domain --}}
    <div class="domain-col">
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
    <div class="gradekey-col">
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


{{--

Update admin/results/index.blade.php (Admin Entry Table)

Update the <thead> and @foreach($results as $result) row in resources/views/admin/results/index.blade.php so the admin has clean dropdowns for all 8 Affective/Psychomotor traits, plus Teacher Comment and Head of School Comment:
 --}}

 {{-- ____________________________________________________________________________________ --}}
class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Student</th>
                <th>Subject</th>
                <th>Exam Term</th>
                <th>CBT (40)</th>
                <th>C/A Test (40)</th>
                <th>Theory (20)</th>
                <th>Total (100)</th>
                <th>%</th>
                <th>Grade</th>
                <th>Marks Obt.</th>
                <th>Affective &amp; Psychomotor (1-5)</th>
                <th>Class Teacher Comment</th>
                <th>Head of School Comment</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @php
            $domainTraits = [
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

        @foreach($results as $result)
            @php
                $savedTraits = is_string($result->psychomotor)
                    ? (json_decode($result->psychomotor, true) ?? [])
                    : [];
            @endphp
            <tr>
                <td>{{ $result->student->user->name ?? '-' }}</td>
                <td>{{ $result->subject->name ?? ($result->exam->subject ?? '-') }}</td>
                <td>{{ $result->exam->title ?? '-' }}</td>
                <td>{{ $result->exam_score ?? 0 }}</td>

                {{-- C/A Test (Max 40) --}}
                <td>
                    <form id="score-{{ $result->id }}"
                          action="{{ route('admin.results.updateSubjectScores', $result->id) }}"
                          method="POST">
                        @csrf
                    </form>
                    <input form="score-{{ $result->id }}"
                           type="number"
                           name="test_score"
                           value="{{ $result->test_score ?? 0 }}"
                           min="0"
                           max="40"
                           step="0.01"
                           class="form-control form-control-sm"
                           style="width: 75px;"
                           required>
                </td>

                {{-- Theory / Written (Max 20) --}}
                <td>
                    <input form="score-{{ $result->id }}"
                           type="number"
                           name="theory_written_score"
                           value="{{ $result->theory_written_score ?? 0 }}"
                           min="0"
                           max="20"
                           step="0.01"
                           class="form-control form-control-sm"
                           style="width: 75px;"
                           required>
                </td>

                <td><strong>{{ $result->total ?? 0 }}</strong></td>
                <td>{{ $result->percentage ?? 0 }}%</td>
                <td><strong>{{ $result->grade ?? '-' }}</strong></td>

                {{-- Marks Obtainable --}}
                <td>
                    <input form="score-{{ $result->id }}"
                           type="number"
                           name="marks_obtainable"
                           value="{{ $result->marks_obtainable ?? 100 }}"
                           min="1"
                           max="100"
                           step="0.01"
                           class="form-control form-control-sm"
                           style="width: 75px;"
                           required>
                </td>

                {{-- 8 Affective & Psychomotor Traits --}}
                <td style="min-width: 210px;">
                    @foreach($domainTraits as $key => $label)
                        <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 11px;">
                            <span class="me-1">{{ $label }}:</span>
                            <select form="score-{{ $result->id }}"
                                    name="traits[{{ $key }}]"
                                    class="form-select form-select-sm py-0"
                                    style="width: 95px; font-size: 11px;">
                                <option value="">--</option>
                                <option value="1" {{ ($savedTraits[$key] ?? '') == '1' ? 'selected' : '' }}>1 - Exc</option>
                                <option value="2" {{ ($savedTraits[$key] ?? '') == '2' ? 'selected' : '' }}>2 - V.Good</option>
                                <option value="3" {{ ($savedTraits[$key] ?? '') == '3' ? 'selected' : '' }}>3 - Good</option>
                                <option value="4" {{ ($savedTraits[$key] ?? '') == '4' ? 'selected' : '' }}>4 - Satis.</option>
                                <option value="5" {{ ($savedTraits[$key] ?? '') == '5' ? 'selected' : '' }}>5 - Need Imp</option>
                            </select>
                        </div>
                    @endforeach
                </td>

                {{-- Class Teacher Comment --}}
                <td>
                    <textarea form="score-{{ $result->id }}"
                              name="teacher_comment"
                              rows="3"
                              class="form-control form-control-sm"
                              style="min-width: 180px;">{{ $result->teacher_comment ?? '' }}</textarea>
                </td>

                {{-- Head of School Comment --}}
                <td>
                    <textarea form="score-{{ $result->id }}"
                              name="head_school_comment"
                              rows="3"
                              class="form-control form-control-sm"
                              style="min-width: 180px;">{{ $result->head_school_comment ?? '' }}</textarea>
                </td>

                {{-- Actions --}}
                <td>
                    <button form="score-{{ $result->id }}" type="submit" class="btn btn-success btn-sm mb-1 w-100">
                        Save Mark
                    </button>
                    <a href="{{ route('admin.results.edit', $result->id) }}" class="btn btn-warning btn-sm w-100">
                        Edit
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
