<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// namespace App\Http\Controllers\Student;

// use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Student;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StudentExamController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:student']);
    }

    // 📌 List exams for student class
    public function index()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $exams = Exam::where('class_id', $student->class_id)
            ->where('is_active', true)
            ->get();

        return view('students.exams.index', compact('exams'));
    }

    // 📌 Exam info page
    public function view(Exam $exam)
    {
        return view('students.exams.view', compact('exam'));
    }

    // 🚀 START CBT
    public function start(Exam $exam)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        // 🔐 Class check
        if ($exam->class_id !== $student->class_id) {
            abort(403, 'This exam is not for your class');
        }

        $exam->load('questions');

        if ($exam->questions->count() === 0) {
            return redirect()->back()->with('error','No questions found for this exam.');
        }

        $result = ExamResult::firstOrCreate(
            [
                'student_id' => $student->id,
                'exam_id'    => $exam->id
            ],
            [
                'subject_id' => $exam->subject_id,
                'term_id'    => $exam->term_id,
                'session_id' => $exam->session_id,
                'started_at' => now(),
            ]
        );

        if ($result->is_submitted) {
            return redirect()->route('student.exams')
                ->with('error','You already submitted this exam.');
        }

        $endTime = Carbon::parse($result->started_at)
            ->addMinutes($exam->duration);

        if (now()->gt($endTime)) {
            $result->update([
                'is_submitted' => true,
                'submitted_at' => now()
            ]);

            return redirect()->route('student.exams')
                ->with('error','Exam time elapsed.');
        }

        return view('students.exams.start', [
            'exam'      => $exam,
            'questions' => $exam->questions,
            'endTime'   => $endTime
        ]);
    }

    // 📝 SUBMIT CBT
    public function submit(Request $request, Exam $exam)
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        $result = ExamResult::where('student_id', $student->id)
            ->where('exam_id', $exam->id)
            ->firstOrFail();

        if ($result->is_submitted) {
            return redirect()->route('student.exams')
                ->with('error','Exam already submitted.');
        }

        // New correction IMPL
        $endTime = Carbon::parse($result->started_at)
            ->addMinutes($exam->duration);

        if (now()->greaterThan($endTime)) {
            // The submitted answers can still be marked when the
            // browser submits automatically at the end of the timer.
            // Do not accept a late manual submission.
            if (!$request->has('answers')) {
                return redirect()->route('student.exams')
                    ->with('error', 'Exam time elapsed.');
            }
        }

        $answers = $request->input('answers', []);

        $questions = $exam->questions()->get();

        // New correction ended

        $score = 0;

        // foreach ($exam->questions as $question) {
        foreach ($questions as $question) {
            // $answer = $request->input('question_'.$question->id);
            $studentAnswer = $answers[$question->id] ?? null;

             if ($studentAnswer === null) {
                continue;
            }

            // if ($studentAnswer === $question->answer) {
            //     $score++;
            // }

            $studentAnswer = trim((string) $studentAnswer);

            if ($question->type === 'mcq') {
                $correctAnswer = $question->correct_option;

                // Compatibility with older question records
                if (!$correctAnswer && isset($question->answer)) {
                    $correctAnswer = $question->answer;
                }

                if (
                    strtoupper($studentAnswer) ===
                    strtoupper(trim((string) $correctAnswer))
                ) {
                    $score++;
                }
            }

            elseif ($question->type === 'fill') {
                $correctAnswer = trim((string) $question->correct_answer);

                if (
                    mb_strtolower($studentAnswer) ===
                    mb_strtolower($correctAnswer)
                ) {
                    $score++;
                }
            }

            elseif ($question->type === 'true_false') {
                $correctAnswer = $question->correct_answer
                    ?: $question->correct_option;

                if (
                    mb_strtolower($studentAnswer) ===
                    mb_strtolower(trim((string) $correctAnswer))
                ) {
                    $score++;
                }
            }
        }

        $totalQuestions = $questions->count();
        // 1. Scale CBT score to 40 marks
        $examScore = $totalQuestions > 0 ? round(($score / $totalQuestions) * 40, 2) : 0;

        // 2. Include any CA (40) or Theory (20) marks already entered by admin
        $testScore   = $result->test_score ?? 0;
        $theoryScore = $result->theory_written_score ?? 0;
        $totalScore  = round($examScore + $testScore + $theoryScore, 2);

        // 3. Calculate percentage & grade (out of 100)
        $percentage = $totalScore;

        if ($percentage >= 90) $grade = 'A';
        elseif ($percentage >= 70) $grade = 'B';
        elseif ($percentage >= 60) $grade = 'C';
        elseif ($percentage >= 50) $grade = 'D';
        elseif ($percentage >= 40) $grade = 'E';
        else $grade = 'F';

        // 4. Save all fields to ExamResult
        $result->exam_score       = $examScore;
        $result->total_questions  = $totalQuestions;
        $result->total            = $totalScore;
        $result->marks_obtainable = 100;
        $result->marks_obtained   = $totalScore;
        $result->percentage       = $percentage;
        $result->grade            = $grade;
        $result->is_submitted     = true;
        $result->submitted_at     = now();

        $result->save();

        // ____________________________



        // }
                /*
        $result->update([
            'score'        => $score,
            'is_submitted' => true,
            'submitted_at' => now()
        ]);*/



            return redirect()->route('student.exams')
            ->with('success',"Exam submitted successfully. CBT Score: {$examScore} / 40 ({$score} / {$totalQuestions} questions)");
    }
}
