<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizMaster extends Model
{
    use HasFactory;
    
    protected $table = 'quiz_master';
    
    protected $fillable = [
        'quizID',
        'name',
        'number_of_questions',
        'created_by',
        'questions_data',
    ];
    
    protected $casts = [
        'questions_data' => 'array',
        'number_of_questions' => 'integer',
        'created_by' => 'integer',
    ];
    
    // Relationships
    public function questions()
    {
        return $this->hasMany(Question::class, 'quiz_id');
    }
    
    public function quizResults()
    {
        return $this->hasMany(QuizResult::class, 'quiz_id');
    }
    
    public function quizHistory()
    {
        return $this->hasMany(QuizHistory::class, 'quiz_id');
    }
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
