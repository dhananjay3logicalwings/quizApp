<?php

namespace App\Livewire;

use App\Models\QuizMaster;
use Livewire\Component;
use Livewire\WithPagination;

class QuizMasterList extends Component
{
    use WithPagination;
    public $search = '';
    public function render()
    {
        $quizList = QuizMaster::with('creator')->where('name','like',"%{$this->search}%")->paginate(10);
        return view('livewire.quiz-master-list',[
            "quizList" => $quizList,
        ]);
    }
}
