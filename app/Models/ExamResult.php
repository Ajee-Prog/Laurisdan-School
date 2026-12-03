<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    use HasFactory;
    // protected $fillable = ['student_id','subject', 'score'];
     protected $fillable = [	'exam_id',	'student_id','subject_id','session_id','term_id',
     	'ca_score','test_score','exam_score','total',
         'total_questions', 'percentage', 'grade', 'grading','theory_written_score',
          'ca_max_marks', 'cbt_max_marks', 'theory_max_marks',

        'marks_obtainable', 'marks_obtained',
        'status', 'started_at',	'submitted_at',	'is_submitted',
        'created_at',	'updated_at', 'psychomotor',
        'teacher_comment',];


    // protected $fillable = ['student_id', 'exam_id','subject_id','session_id','term_id','subject', 'score', 'total', 'taken_at'];
protected $table = 'exam_results';
protected $casts = [
    'started_at'   => 'datetime',
    'submitted_at'=> 'datetime',
    'is_submitted'=> 'boolean',
    'percentage' => 'decimal:2',
    'ca_score' => 'integer',
        'exam_score' => 'integer',
        'theory_written_score' => 'integer',
        'ca_max_marks' => 'integer',
        'cbt_max_marks' => 'integer',
        'theory_max_marks' => 'integer',
];

    public function student(){
        return $this->belongsTo(\App\Models\Student::class, 'student_id');
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }
        public function term()
    {
        return $this->belongsTo(Term::class, 'term_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    // New added
//     public function subject()
// {
//     return $this->belongsTo(Subject::class);
// }

    // New implementation
    public function session()
    {
        return $this->belongsTo(SessionModel::class, 'session_id');
    }

    // public function term()
    // {
    //     return $this->belongsTo(Term::class);
    // }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id'); // or Teacher model
    }

    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Calculate the total marks obtainable.
     */
    public function getTotalObtainableAttribute()
    {
        return (int) $this->ca_max_marks
            + (int) $this->cbt_max_marks
            + (int) $this->theory_max_marks;
    }

    /**
     * Calculate the total marks obtained.
     */
    public function getCalculatedTotalAttribute()
    {
        return (int) $this->ca_score
            + (int) $this->exam_score
            + (int) $this->theory_written_score;
    }

}
