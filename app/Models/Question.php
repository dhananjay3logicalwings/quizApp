<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'quiz_id',
        'question_text',
        'marks',
    ];
    
    protected $casts = [
        'marks' => 'integer',
    ];
    
    // Relationships
    public function quiz()
    {
        return $this->belongsTo(QuizMaster::class, 'quiz_id');
    }
    
    public function options()
    {
        return $this->hasMany(Option::class);
    }
    
    public function quizHistory()
    {
        return $this->hasMany(QuizHistory::class);
    }
}