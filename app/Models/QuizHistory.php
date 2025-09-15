<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizHistory extends Model
{
    use HasFactory;
    protected $table = 'quiz_history';
    
    protected $fillable = [
        'quiz_id',
        'user_id',
        'question_id',
        'option_id',
        'is_correct',
        'attemptID',
    ];
    
    protected $casts = [
        'is_correct' => 'boolean',
    ];
    
    // Relationships
    public function quiz()
    {
        return $this->belongsTo(QuizMaster::class, 'quiz_id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function question()
    {
        return $this->belongsTo(Question::class);
    }
    
    public function option()
    {
        return $this->belongsTo(Option::class);
    }
}