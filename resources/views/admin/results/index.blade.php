@extends('layouts.app')

@section('content')

<div class="container-fluid" style="margin-top: 90px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mt-4 text-primary">Manage Student Results</h3>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Go to Dashboard</a>
    </div>

    {{-- <!-- +++++++++++++++++++++++++++++++++++--> --}}
    {{-- Student Attendance, Weight & Height Quick Update Card --}}
@php
    $uniqueStudents = $results->pluck('student')->filter()->unique('id');
@endphp

@if($uniqueStudents->isNotEmpty())
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white fw-bold">
            Update Student Attendance, Weight &amp; Height
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead class="table-secondary">
                    <tr>
                        <th>Student Name</th>
                        <th>Times School Opened</th>
                        <th>Times Present</th>
                        <th>Times Absent</th>
                        <th>Weight (e.g. 54KG)</th>
                        <th>Height (e.g. 5FT 3 INCH)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($uniqueStudents as $stu)
                        <tr>
                            <form action="{{ route('admin.students.updateReportDetails', $stu->id) }}" method="POST">
                                @csrf
                                <td class="fw-bold">{{ $stu->user->name ?? ($stu->first_name . ' ' . $stu->last_name) }}</td>
                                <td>
                                    <input type="number" name="school_open" value="{{ $stu->school_open }}" min="0" class="form-control form-control-sm" placeholder="e.g. 110">
                                </td>
                                <td>
                                    <input type="number" name="student_present" value="{{ $stu->student_present }}" min="0" class="form-control form-control-sm" placeholder="e.g. 108">
                                </td>
                                <td>
                                    <input type="number" name="student_absent" value="{{ $stu->student_absent }}" min="0" class="form-control form-control-sm" placeholder="Auto or manual">
                                </td>
                                <td>
                                    <input type="text" name="weight" value="{{ $stu->weight }}" class="form-control form-control-sm" placeholder="e.g. 54KG">
                                </td>
                                <td>
                                    <input type="text" name="height" value="{{ $stu->height }}" class="form-control form-control-sm" placeholder="e.g. 5FT 3 INCH">
                                </td>
                                <td>
                                    <button type="submit" class="btn btn-primary btn-sm w-100">Update</button>
                                </td>
                            </form>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- <!--Attendance Result Top ends Here--> --}}

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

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

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Exam Term</th>
                    <th>CBT (40)</th>
                    <th>Test Score (40)</th>
                    <th>Theory/Written (20)</th>
                    <th>Total (100)</th>
                    <th>%</th>
                    <th>Grade</th>
                    <th>Marks Obtainable</th>
                    <th>Marks Obtained</th>
                    <th>Affective &amp; Psychomotor (1-5)</th>
                    <th>Class Teacher Comment</th>
                    <th>Head of School Comment</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($results as $result)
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

                        {{-- Test Score / CA (Max 40) --}}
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

                        {{-- Marks Obtainable (100) --}}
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

                        {{-- Marks Obtained --}}
                        <td>{{ $result->marks_obtained ?? ($result->total ?? 0) }}</td>

                        {{-- Affective & Psychomotor Traits (1-5) --}}
                        <td style="min-width: 215px;">
                            @foreach($domainTraits as $key => $label)
                                <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 11px;">
                                    <span class="me-1">{{ $label }}:</span>
                                    <select form="score-{{ $result->id }}"
                                            name="traits[{{ $key }}]"
                                            class="form-select form-select-sm py-0"
                                            style="width: 98px; font-size: 11px;">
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
                                      style="min-width: 170px;">{{ $result->teacher_comment ?? '' }}</textarea>
                        </td>

                        {{-- Head of School Comment --}}
                        <td>
                            <textarea form="score-{{ $result->id }}"
                                      name="head_school_comment"
                                      rows="3"
                                      class="form-control form-control-sm"
                                      style="min-width: 170px;">{{ $result->head_school_comment ?? '' }}</textarea>
                        </td>

                        {{-- Action Buttons --}}
                        <td style="min-width: 95px;">
                            <button form="score-{{ $result->id }}" type="submit" class="btn btn-success btn-sm w-100 mb-1">
                                Save Mark
                            </button>
                            <a href="{{ route('admin.results.edit', $result->id) }}" class="btn btn-warning btn-sm w-100">
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="15" class="text-center text-muted py-3">No student results found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
