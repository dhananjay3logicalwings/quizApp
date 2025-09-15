<?php

namespace App\Livewire;

use App\Models\QuizResult;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class MyQuiz extends Component
{
    use WithPagination;
    public function render()
    {
        $user = auth()->id();
        $quizResult = QuizResult::with(['quiz.questions'])->where('user_id',$user)->paginate(10);
        return view('livewire.my-quiz',[
            "quizResult" => $quizResult,
        ]);
    }
}
