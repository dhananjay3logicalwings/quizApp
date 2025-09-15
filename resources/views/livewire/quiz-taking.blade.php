<div class="py-12">
    @if (!$quizStarted)
    <!-- Quiz Start Screen -->
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-gray-900">{{ $quiz->name }}</h1>
                <p class="text-gray-600 mt-1">Quiz ID: {{ $quiz->quizID }}</p>
                <p class="text-gray-600 mt-1">User: {{ $user->name }}</p>
                <p class="text-gray-600 mt-1">Attempt ID: {{ $attemptID }}</p>
            </div>

            <div class="p-6">
                <div class="text-center">
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-700 mb-4">Ready to Start?</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-blue-600">{{ count($questions) }}</div>
                                <div class="text-sm text-blue-800">Questions</div>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-green-600">{{ $questions->sum('marks') }}</div>
                                <div class="text-sm text-green-800">Total Marks</div>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <div class="text-2xl font-bold text-purple-600">{{ auth()->user()->name }}</div>
                                <div class="text-sm text-purple-800">Student</div>
                            </div>
                        </div>
                    </div>

                    <button wire:click="startQuiz"
                        class="inline-flex items-center px-8 py-3 border border-transparent text-lg font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 p-2">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h8m-5-8v8m0 0l3-3m-3 3l-3-3"></path>
                        </svg>
                        Start Quiz
                    </button>
                </div>
            </div>
        </div>
    </div>
    @elseif (!$quizCompleted)
    <!-- Quiz Taking Interface -->
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">{{ $quiz->name }}</h1>
                        <p class="text-sm text-gray-600">Question {{ $currentQuestionIndex + 1 }} of {{ count($questions) }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-600">Progress</div>
                        <div class="w-32 bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ (($currentQuestionIndex + 1) / count($questions)) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Question -->
            <div class="p-6">
                @php $currentQuestion = $this->getCurrentQuestion(); @endphp

                @if($currentQuestion)
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">
                        {{ $currentQuestion->question_text }}
                    </h2>
                    <div class="text-sm text-gray-600 mb-4">
                        Marks: {{ $currentQuestion->marks }}
                    </div>
                </div>

                <!-- Options -->
                <div class="space-y-3 mb-8">
                    @foreach($currentQuestion->options as $option)
                    <label class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer {{ $answers[$currentQuestion->id] == $option->id ? 'bg-blue-50 border-blue-300' : '' }}">
                        <input type="radio"
                            name="question_{{ $currentQuestion->id }}"
                            id="q{{ $currentQuestion->id }}_o{{ $option->id }}"
                            wire:model="answers.{{ $currentQuestion->id }}"
                            value="{{ $option->id }}"
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                        <span class="ml-3 text-gray-700">{{ $option->option_text }}</span>
                    </label>
                    @endforeach
                </div>

                <!-- Navigation -->
                <div class="flex justify-between items-center">
                    <button wire:click="previousQuestion"
                        @if($this->isFirstQuestion()) disabled @endif
                        class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Previous
                    </button>

                    @if($this->isLastQuestion())
                    <button wire:click="finishQuiz"
                        class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Finish Quiz
                    </button>
                    @else
                    <button wire:click="nextQuestion"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Next
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
    @else
    <!-- Quiz Results -->
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-gray-900">Quiz Results</h1>
                <p class="text-gray-600 mt-1">{{ $quiz->name }}</p>
            </div>

            <div class="p-6">
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-24 h-24 rounded-full {{ $result->percentage >= 70 ? 'bg-green-100' : ($result->percentage >= 50 ? 'bg-yellow-100' : 'bg-red-100') }}">
                        <span class="text-3xl font-bold {{ $result->percentage >= 70 ? 'text-green-600' : ($result->percentage >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                            {{ $result->percentage }}%
                        </span>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-800 mt-4">
                        {{ $result->percentage >= 70 ? 'Excellent!' : ($result->percentage >= 50 ? 'Good Job!' : 'Keep Practicing!') }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $result->correctAnswers }}</div>
                        <div class="text-sm text-blue-800">Correct Answers</div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $result->score }}</div>
                        <div class="text-sm text-green-800">Score</div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                        <div class="text-2xl font-bold text-purple-600">{{ $result->totalMarks }}</div>
                        <div class="text-sm text-purple-800">Total Marks</div>
                    </div>
                </div>

                <div class="text-center">
                    <a href="{{ route('quizmaster') }}"
                        class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Quiz List
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>