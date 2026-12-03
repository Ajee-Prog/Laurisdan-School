@extends('layouts.app')

@section('content')


{{-- <form method="GET" action="{{ route('admin.results') }}" class="row mb-3">
  <div class="col-md-3">
    <select name="session_id" class="form-control">
      <option value="">-- All Sessions --</option>
      @foreach($sessions as $s)
        <option value="{{ $s->id }}" {{ request('session_id') == $s->id ? 'selected' : '' }}>
          {{ $s->name }}
        </option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3">
    <select name="term_id" class="form-control">
      <option value="">-- All Terms --</option>
      @foreach($terms as $t)
        <option value="{{ $t->id }}" {{ request('term_id') == $t->id ? 'selected' : '' }}>
          {{ $t->name }}
        </option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3">
    <select name="subject_id" class="form-control">
      <option value="">-- All Subjects --</option>
      @foreach($subjects as $sub)
        <option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>
          {{ $sub->name }}
        </option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3">
    <button type="submit" class="btn btn-primary">Filter</button>
    <a href="{{ route('admin.results.pdf', request()->all()) }}" class="btn btn-danger">Export PDF</a>
  </div>
</form> --}}

{{-- New result pattern --}}

<div class="container-fluid" style="margin-top: 90px;">
    <div class="row justify-content-between mb-3">
        <h3 class="mt-5 text-primary" >Manage Student Results</h3>
        <a href="{{ route('dashboard') }}">Go to Dashboard </a>
    </div>






    {{-- New Table --}}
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

    <!--<div class="table-responsive"-->

        <table class="table  table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Student</th>
                <th>Subject</th>
                <th>Exam Term</th>
                <th>Exam Score</th>
                <th>Test Score</th>
                <th>Theory/Written</th>
                <th>Total</th>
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
{{--
    form action="{{ route('admin.results.test_score') }}" method="POST">
                @csrf
                 --}}
    @foreach($results as $result)


        @php
                $savedTraits = is_string($result->psychomotor)
                    ? (json_decode($result->psychomotor, true) ?? [])
                    : [];
            @endphp
    <tr>

        <td>{{ $result->student->user->name }}</td>
        <td>{{ $result->subject->name ?? ($result->exam->subject ?? '-') }}</td>
        <td>{{ $result->exam->title ?? '-' }}</td>
        <td>{{ $result->exam_score ?? 0 }}</td>

        {{--<!--To Use is correct
            <form id="score-{{ $result->id }}"
                      action="{{ route('admin.results.updateSubjectScores', $result->id) }}"
                      method="POST">
                    @csrf
                </form>
        --> --}}

         <form id="score-{{ $result->id }}"
                      action="{{ route('admin.results.updateSubjectScores', $result->id) }}"
                      method="POST">
                    @csrf
                </form>

        <td>
            {{--<!--To Use is correct
            <form action="{{ route('admin.results.updateSubjectScores', $result->id) }}" method="POST">
                @csrf
                <input type="hidden" name="result_id" value="{{ $result->id }}">

                <input type="number"
                       name="test_score"
                       value="{{ $result->test_score }}"
                       class="form-control">
                      --> --}}

                      <input form="score-{{ $result->id }}" type="number" name="test_score"
                           value="{{ $result->test_score ?? 0 }}"
                           min="0"
                           max="40"
                           step="0.01"
                           class="form-control"
                           required>

        </td>

        <td>
            <input form="score-{{ $result->id }}"
                           type="number"
                           name="theory_written_score"
                           value="{{ $result->theory_written_score ?? 0 }}"
                           min="0"
                           max="20"
                           step="0.01"
                           class="form-control"
                           required>
        </td>
        <td>{{ $result->total ?? 0 }}</td>
        <td>{{ $result->percentage ?? 0 }}%</td>
        <td>{{ $result->grade ?? '-'}}</td>

        <!--Marks Obtainable-->


                            @csrf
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

                            <td>
                                <!--<input type="number"
                                       name="marks_obtained"
                                       class="form-control"
                                       min="0"
                                       step="0.01"
                                       value="{{ $result->marks_obtained }}"
                                       required> -->

                                       {{ $result->marks_obtained ?? ($result->total ?? 0) }}
                            </td>
        <!-- Psychomotor -->
        {{-- 8 Affective & Psychomotor Traits --}}
        <td style="min-width: 210px;">
            @foreach($domainTraits as $key => $label)
            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 11px;">
                            <span class="me-1">{{ $label }}:</span>
            <select name="traits[{{ $key }}]" form="score-{{ $result->id }}" class="form-select form-select-sm py-0"
                                    style="width: 95px; font-size: 11px;">
                <option value="">--</option>
                <option value="1" {{ ($savedTraits[$key] ?? '') == '1' ? 'selected' : '' }}> 1 - Excellent</option>

                <option value="2" {{ ($savedTraits[$key] ?? '') == '2' ? 'selected' : '' }}>2 - Very Good</option>

                <option value="3" {{ ($savedTraits[$key] ?? '') == '3' ? 'selected' : '' }}>3 - Good</option>

                <option value="4" {{ ($savedTraits[$key] ?? '') == '4' ? 'selected' : '' }}>4 - Satisfactory</option>

                <option value="5" {{ ($savedTraits[$key] ?? '') == '5' ? 'selected' : '' }}>5 - Need Improvement</option>
                {{--<!--<option value="Not Applicable" {{ $result->psychomotor == 'Not Applicable' ? 'selected' : '' }}>Not Applicable</option>-->--}}
            </select>
            </div>
        </td>

        <!-- Teacher Comment -->
        {{-- Class Teacher Comment --}}
        <td>
            {{--<!--<input form="score-{{ $result->id }}" type="text" name="teacher_comment" value="{{ $result->teacher_comment ?? '' }}">--> --}}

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
        {{-- Teacher comment ends here. I need form to wrap psycho and comment --}}

        <td>
                <button form="score-{{ $result->id }}" type="submit" class="btn btn-success btn-sm mb-1 w-100">Save Mark</button>
                {{-- New added button --}}
                <a href="{{ route('admin.results.edit', $result->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>
           {{-- <!--</form>--> --}}
        </td>
    </tr>
    {{-- </form> --}}
    @endforeach
    </tbody>
</table>
</div>
</div>


{{-- New for Student result page --}}

{{-- New for Student result page Ends --}}



@endsection
