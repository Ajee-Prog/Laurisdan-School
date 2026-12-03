<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamResult;
use App\Models\Student;
use Illuminate\Http\Request;

class AdminResultController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }
    //  public function index()
     public function index(Request $request)
    {
        // $results = ExamResult::with('student.user','exam')->latest()->get();
        // $results = ExamResult::with('student.user', 'subject','exam','term','session')
        //     ->when($request->term_id, fn($q) => $q->where('term_id', $request->term_id))
        //         ->when($request->session_id, fn($q) => $q->where('session_id', $request->session_id))
        //         ->get();

        $results = ExamResult::with(['student.user','subject','exam','term','session'
            ])
            ->when($request->filled('term_id'), function ($query) use ($request) {
                $query->where('term_id', $request->term_id);
            })
            ->when($request->filled('session_id'), function ($query) use ($request) {
                $query->where('session_id', $request->session_id);
            })
            ->latest()
            ->get();

        return view('admin.results.index', compact('results'));
    }
    /*
        public function index(Request $request)
        {
            $results = ExamResult::with(['student', 'subject', 'exam'])
                ->when($request->term_id, fn($q) => $q->where('term_id', $request->term_id))
                ->when($request->session_id, fn($q) => $q->where('session_id', $request->session_id))
                ->get();

            return view('admin.results.index', compact('results'));
        }
     */

    public function edit($id)
    {
        // $result = ExamResult::with('student.user','exam')->findOrFail($id);
        $result = ExamResult::with('student.user','exam','subject','term','session')->findOrFail($id);

        return view('admin.results.edit', compact('result'));
    }

    public function update(\Illuminate\Http\Request $request, $id)
    {
        $result = ExamResult::findOrFail($id);

        $request->validate([
            'score' => 'required|numeric|min:0'
        ]);

        // $result->update([
        //     'score' => $request->score
        // ]); //This was working perfect
        //New added
        if ($request->filled('score')) {
            $result->exam_score = $request->score;
            $result->total = (int) $result->ca_score
                + (int) $result->test_score
                + (int) $result->exam_score;

            $result->save();
        }

        return redirect()->route('admin.results.index')
            ->with('success','Result updated successfully');
    }



    // New update test score
    private function grade($score)
    {
        if ($score >= 90) return 'A';
        if ($score >= 70) return 'B';
        if ($score >= 60) return 'C';
        if ($score >= 50) return 'D';
        if ($score >= 40) return 'E';
        return 'F';
    }

    // public function updateTestScore(Request $request , $id)
    public function updateTestScore(Request $request)
    {
         $request->validate([
            'result_id' => 'required|exists:exam_results,id',
            'test_score' => 'nullable|numeric|min:0|max:40', // CA max 40,
            'theory_written_score' => 'nullable|numeric|min:0|max:20', // Theory max 20
            'psychomotor' => 'nullable|string|max:255',
            'teacher_comment' => 'nullable|string|max:2000',
        ]);
        // End of new added

        $result = ExamResult::findOrFail($request->result_id);

        // 1. Save manual scores (CA = max 40, Theory = max 20)

        $result->test_score = $request->test_score ?? 0;
        $result->theory_written_score = $request->theory_written_score ?? 0;

        // 2. Calculate Total out of 100 (CBT 40 + CA 40 + Theory 20)
        $cbtScore      = $result->exam_score ?? 0;

        $result->total = round($cbtScore + $result->test_score + $result->theory_written_score, 2);

        // Use manually entered marks if available.
        //New added

        // 3. Calculate Percentage & Grade (out of 100)
        $result->marks_obtainable = 100;
        $result->marks_obtained   = $result->total;
        $result->percentage       = $result->total;
        $result->grade            = $this->grade($result->percentage);


        // 4. Extra fields
    $result->psychomotor     = $request->psychomotor;
    $result->teacher_comment = $request->teacher_comment;

    $result->save();

    // ________________________________________________________________
            // $result->percentage = $result->total; //This OLD can be commented if calculation goes wrong
        // ✅ PERCENTAGE
        // $result->percentage = ($result->total / 100) * 100;
        // $result->percentage = round($percentage, 2);

        //  GRADE
        /*
        if ($result->percentage >= 90) $result->grade = 'A';
        elseif ($result->percentage >= 70) $result->grade = 'B';
        elseif ($result->percentage >= 60) $result->grade = 'C';
        elseif ($result->percentage >= 50) $result->grade = 'D';
        else $result->grade = 'F';
        // $result->grade = $this->grade($result->total);
        $result->grade = $this->grade($percentage);

        */

        /*
        $result->ca_score = $request->ca_score;

        // ✅ TOTAL
        $result->total = $result->ca_score + $result->test_score + $result->exam_score;

        // ✅ PERCENTAGE
        $result->percentage = ($result->total / 100) * 100;
        */



        return back()->with('success', 'Scores, psychomotor, and teacher comment saved successfully.');
    }
    /*
    public function update(Request $request, $id)
    {
        $result = ExamResult::findOrFail($id);

        $result->test_score = $request->test_score;
        $result->exam_score = $request->exam_score;
        $result->ca_score = $request->ca_score;

        // ✅ TOTAL
        $result->total = $result->ca_score + $result->test_score + $result->exam_score;

        // ✅ PERCENTAGE
        $result->percentage = ($result->total / 100) * 100;

        // ✅ GRADE
        if ($result->percentage >= 70) $result->grade = 'A';
        elseif ($result->percentage >= 60) $result->grade = 'B';
        elseif ($result->percentage >= 50) $result->grade = 'C';
        elseif ($result->percentage >= 40) $result->grade = 'D';
        else $result->grade = 'F';

        // ✅ EXTRA FIELDS
        $result->psychomotor = $request->psychomotor;
        $result->teacher_comment = $request->teacher_comment;

        $result->save();

        return back()->with('success', 'Result Updated Successfully');
    }
     */

     // Admin manually enters marks obtainable and marks obtained
    public function updateMarks(Request $request, $id)
    {
        $request->validate([
            'marks_obtainable' => 'required|numeric|min:0',
            'marks_obtained' => 'required|numeric|min:0',
        ]);

        $obtainable = (float) $request->marks_obtainable;
        $obtained = (float) $request->marks_obtained;

        if ($obtained > $obtainable) {
            return back()
                ->withErrors([
                    'marks_obtained' =>
                        'Marks obtained cannot be greater than marks obtainable.'
                ])
                ->withInput();
        }

        $result = ExamResult::findOrFail($id);

        $percentage = $obtainable > 0
            ? ($obtained / $obtainable) * 100
            : 0;

        $result->marks_obtainable = $obtainable;
        $result->marks_obtained = $obtained;
        $result->percentage = round($percentage, 2);
        $result->grade = $this->grade($percentage);

        $result->save();

        return back()->with(
            'success',
            'Marks obtainable, marks obtained, percentage and grade saved successfully.'
        );
    }

    // Admin manually updates attendance and physical report details
    public function updateStudentReportDetails(Request $request, $id)
    {
        $request->validate([
            'school_open' => 'nullable|integer|min:0',
            'student_present' => 'nullable|integer|min:0',
            'student_absent' => 'nullable|integer|min:0',
            'weight' => 'nullable|string|max:50',
            'height' => 'nullable|string|max:50',
        ]);

        $student = Student::findOrFail($id);

        $schoolOpen     = $request->filled('school_open') ? (int) $request->school_open : $student->school_open;
        $studentPresent = $request->filled('student_present') ? (int) $request->student_present : $student->student_present;

        // Auto-calculate absent days if not manually entered
        if ($request->filled('student_absent')) {
            $studentAbsent = (int) $request->student_absent;
        } elseif ($schoolOpen !== null && $studentPresent !== null) {
            $studentAbsent = max(0, $schoolOpen - $studentPresent);
        } else {
            $studentAbsent = $student->student_absent;
        }

        $student->update([
            'school_open'     => $schoolOpen,
            'student_present' => $studentPresent,
            'student_absent'  => $studentAbsent,
            'weight'          => $request->weight,
            'height'          => $request->height,
        ]);

        return back()->with('success', 'Student attendance, weight, and height updated successfully.');

        // $schoolOpen = (int) ($request->school_open ?? 0);
        // $present = (int) ($request->student_present ?? 0);
        /*
        $absent = (int) ($request->student_absent ?? 0);

        if ($present + $absent > $schoolOpen) {
            return back()->withErrors([
                'student_present' =>
                    'Present days plus absent days cannot exceed school days opened.'
            ])->withInput();
        }

        $student->school_open = $request->school_open;
        $student->student_present = $request->student_present;
        $student->student_absent = $request->student_absent;
        $student->weight = $request->weight;
        $student->height = $request->height;

        $student->save();

        return back()->with(
            'success',
            'Student report details updated successfully.'
        ); */
    }

    // Using UpdateSujectScore
        public function updateSubjectScores(Request $request, $id)
    {
        $request->validate([
            'test_score'           => 'required|numeric|min:0|max:40',
            'theory_written_score' => 'required|numeric|min:0|max:20',
            'marks_obtainable'     => 'required|numeric|min:1|max:100',
            'psychomotor'          => 'nullable|string|max:255',
            'teacher_comment'      => 'nullable|string|max:2000',
            'traits'               => 'nullable|array',

            'head_school_comment'  => 'nullable|string|max:2000',
        ]);

        $result = ExamResult::findOrFail($id);

        $caTest = (float) $request->test_score;
        $exam = (float) ($result->exam_score ?? 0);
        $theory = (float) $request->theory_written_score;
        $obtainable = (float) $request->marks_obtainable;

        $obtained = round($caTest + $exam + $theory, 2);

        if ($obtained > $obtainable) {
            return back()->withErrors([
                'marks_obtainable' =>
                    'The total score (' . $obtained . ') cannot exceed the marks obtainable (' . $obtainable . ').'
            ])->withInput();
        }

        $percentage = ($obtained / $obtainable) * 100;

        // Clean empty trait selections
        $traits = array_filter($request->input('traits', []), fn($v) => $v !== null && $v !== '');

        $psychoJson = !empty($traits) ? json_encode($traits) : $result->psychomotor;

        $result->test_score = $caTest;
        $result->theory_written_score = $theory;
        $result->marks_obtainable = $obtainable;
        $result->marks_obtained = $obtained;
        $result->total = $obtained;
        $result->percentage = round($percentage, 2);
        $result->grade = $this->grade($percentage);
        // $result->psychomotor          = $request->psychomotor;
        $result->psychomotor          = $psychoJson;
        $result->teacher_comment      = $request->teacher_comment;
        $result->head_school_coment  = $request->head_school_comment;

        $result->save();

        return back()->with('success', 'Subject result updated successfully.');
    }
}
