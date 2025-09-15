<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizResult extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'quiz_id',
        'user_id',
        'score',
        'completed_at',
        'attemptID',
    ];
    
    protected $casts = [
        'score' => 'integer',
        'completed_at' => 'datetime',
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
}