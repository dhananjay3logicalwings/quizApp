<?php

namespace App\Livewire;

use App\Models\QuizMaster;
use App\Models\Question;
use App\Models\Option;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Str;

#[Layout('layouts.app')]
class CreateQuiz extends Component
{
    public $quizId;
    public $name = '';
    public $numberOfQuestions = 1;
    public $questions = [];
    public $showQuestions = false;
    public $currentStep = 1; // 1: Basic info, 2: Questions

    public function mount()
    {
        $this->generateQuizId();
    }

    public function generateQuizId()
    {
        $this->quizId = 'QUIZ-' . strtoupper(Str::random(8));
    }

    public function generateQuestions()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'numberOfQuestions' => 'required|integer|min:1|max:50',
        ]);

        // Initialize questions array
        $this->questions = [];
        for ($i = 1; $i <= $this->numberOfQuestions; $i++) {
            $this->questions[] = [
                'question_number' => $i,
                'question_text' => '',
                'options' => ['', '', '', ''],
                'correct_answer' => 0,
                'marks' => 1,
            ];
        }

        $this->showQuestions = true;
        $this->currentStep = 2;
    }

    public function updateQuestion($index, $field, $value)
    {
        if ($field === 'options') {
            $this->questions[$index]['options'] = $value;
        } else {
            $this->questions[$index][$field] = $value;
        }
    }

    public function addOption($questionIndex)
    {
        $this->questions[$questionIndex]['options'][] = '';
    }

    public function removeOption($questionIndex, $optionIndex)
    {
        if (count($this->questions[$questionIndex]['options']) > 2) {
            unset($this->questions[$questionIndex]['options'][$optionIndex]);
            $this->questions[$questionIndex]['options'] = array_values($this->questions[$questionIndex]['options']);
            
            // Adjust correct answer if needed
            if ($this->questions[$questionIndex]['correct_answer'] >= count($this->questions[$questionIndex]['options'])) {
                $this->questions[$questionIndex]['correct_answer'] = 0;
            }
        }
    }

    public function saveQuiz()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'questions.*.question_text' => 'required|string',
            'questions.*.marks' => 'required|integer|min:1',
            'questions.*.correct_answer' => 'required|integer|min:0',
        ]);

        // Validate that all questions have at least 2 options
        foreach ($this->questions as $index => $question) {
            $validOptions = array_filter($question['options'], function($option) {
                return !empty(trim($option));
            });
            
            if (count($validOptions) < 2) {
                $this->addError("questions.{$index}.options", "Question " . ($index + 1) . " must have at least 2 options.");
                return;
            }
        }

        // Create the quiz
        $quiz = QuizMaster::create([
            'quizID' => $this->quizId,
            'name' => $this->name,
            'number_of_questions' => $this->numberOfQuestions,
            'created_by' => auth()->id(),
        ]);

        // Save questions and options to separate tables
        foreach ($this->questions as $questionData) {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'question_text' => $questionData['question_text'],
                'marks' => $questionData['marks'],
            ]);

            // Save options for this question
            foreach ($questionData['options'] as $optionIndex => $optionText) {
                if (!empty(trim($optionText))) {
                    Option::create([
                        'question_id' => $question->id,
                        'option_text' => $optionText,
                        'is_correct' => $optionIndex == $questionData['correct_answer'],
                    ]);
                }
            }
        }

        session()->flash('success', 'Quiz created successfully!');
        return redirect()->route('quizmaster');
    }

    public function goBack()
    {
        $this->currentStep = 1;
        $this->showQuestions = false;
        $this->questions = [];
    }

    public function render()
    {
        return view('livewire.create-quiz');
    }
}
