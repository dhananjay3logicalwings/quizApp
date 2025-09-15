<?php

namespace App\Livewire;

use App\Models\QuizMaster;
use App\Models\Question;
use App\Models\Option;
use App\Models\QuizResult;
use App\Models\QuizHistory;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class QuizTaking extends Component
{
    public $quiz;
    public $questions;
    public $currentQuestionIndex = 0;
    public $answers = [];
    public $quizStarted = false;
    public $quizCompleted = false;
    public $result = null;
    public $user = null;
    public $attemptID = null;

    public function mount(QuizMaster $quiz)
    {
        $this->quiz = $quiz;
        $this->user = auth()->user();
        $this->attemptID = rand(100000,999999);
        $this->questions = $quiz->questions()->with('options')->get();
        
        // Initialize answers array
        foreach ($this->questions as $question) {
            $this->answers[$question->id] = null;
        }
    }

    public function startQuiz()
    {
        $this->quizStarted = true;
    }

    public function nextQuestion()
    {
        if ($this->currentQuestionIndex < count($this->questions) - 1) {
            $this->currentQuestionIndex++;
        }
    }

    public function previousQuestion()
    {
        if ($this->currentQuestionIndex > 0) {
            $this->currentQuestionIndex--;
        }
    }

    public function selectAnswer($questionId, $optionId)
    {
        $this->answers[$questionId] = $optionId;
    }

    public function finishQuiz()
    {
        $this->quizCompleted = true;
        $this->calculateResult();
    }

    public function calculateResult()
    {
        $score = 0;
        $totalMarks = 0;
        $correctAnswers = 0;
        $totalQuestions = count($this->questions);

        foreach ($this->questions as $question) {
            $totalMarks += $question->marks;
            
            if (isset($this->answers[$question->id])) {
                $selectedOption = Option::find($this->answers[$question->id]);
                
                if ($selectedOption && $selectedOption->is_correct) {
                    $score += $question->marks;
                    $correctAnswers++;
                }
                
                // Store quiz history
                QuizHistory::create([
                    'attemptID' => $this->attemptID,
                    'quiz_id' => $this->quiz->id,
                    'user_id' => auth()->id(),
                    'question_id' => $question->id,
                    'option_id' => $this->answers[$question->id],
                    'is_correct' => $selectedOption ? $selectedOption->is_correct : false,
                ]);
            } 
        }

        // Store quiz result
        $this->result = QuizResult::create([
            'attemptID' => $this->attemptID,
            'quiz_id' => $this->quiz->id,
            'user_id' => auth()->id(),
            'score' => $score,
            'completed_at' => now(),
        ]);

        $this->result->percentage = round(($score / $totalMarks) * 100, 2);
        $this->result->correctAnswers = $correctAnswers;
        $this->result->totalQuestions = $totalQuestions;
        $this->result->totalMarks = $totalMarks;
    }

    public function getCurrentQuestion()
    {
        return $this->questions[$this->currentQuestionIndex] ?? null;
    }

    public function isLastQuestion()
    {
        return $this->currentQuestionIndex === count($this->questions) - 1;
    }

    public function isFirstQuestion()
    {
        return $this->currentQuestionIndex === 0;
    }

    public function render()
    {
        return view('livewire.quiz-taking');
    }
}