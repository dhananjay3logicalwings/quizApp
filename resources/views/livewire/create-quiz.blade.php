<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="w-full p-4 text-center bg-white border border-gray-200 shadow-sm sm:p-8">
                <h3 class="flex mb-2 text-2xl font-bold text-gray-900 justify-start">Create New Quiz</h3>
            </div>
        </div>
    </div>

    @if ($currentStep == 1)
        <!-- Step 1: Basic Quiz Information -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-5">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="w-full p-6">
                    <form wire:submit.prevent="generateQuestions">
                        <div class="space-y-6">
                            <!-- Quiz ID (Read-only) -->
                            <div>
                                <label for="quizId" class="block text-sm font-medium text-gray-700">Quiz ID</label>
                                <div class="mt-1 flex rounded-md shadow-sm">
                                    <input type="text" 
                                           wire:model="quizId" 
                                           readonly 
                                           class="flex-1 min-w-0 block w-full px-3 py-2 border border-gray-300 rounded-l-md bg-gray-50 text-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <button type="button" 
                                            wire:click="generateQuizId"
                                            class="inline-flex items-center px-3 py-2 border border-l-0 border-gray-300 rounded-r-md bg-gray-50 text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                        </svg>
                                    </button>
                                </div>
                                <p class="mt-1 text-sm text-gray-500">Unique identifier for your quiz (auto-generated)</p>
                            </div>

                            <!-- Quiz Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Quiz Name</label>
                                <input type="text" 
                                       wire:model="name" 
                                       id="name"
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                       placeholder="Enter quiz name">
                                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Number of Questions -->
                            <div>
                                <label for="numberOfQuestions" class="block text-sm font-medium text-gray-700">Number of Questions</label>
                                <input type="number" 
                                       wire:model="numberOfQuestions" 
                                       id="numberOfQuestions"
                                       min="1" 
                                       max="50"
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                       placeholder="Enter number of questions">
                                @error('numberOfQuestions') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Generate Button -->
                            <div class="flex justify-end">
                                
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Generate Questions
                                    <svg class="ml-2 -mr-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        <!-- Step 2: Questions -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-5">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="w-full p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold text-gray-700">Quiz Questions</h2>
                        <button wire:click="goBack" 
                                class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back
                        </button>
                    </div>

                    <form wire:submit.prevent="saveQuiz">
                        <div class="space-y-8">
                            @foreach($questions as $index => $question)
                                <div class="border border-gray-200 rounded-lg p-6 bg-gray-50">
                                    <div class="flex justify-between items-center mb-4">
                                        <h3 class="text-lg font-medium text-gray-700">Question {{ $question['question_number'] }}</h3>
                                        <span class="text-sm text-gray-500">Marks: {{ $question['marks'] }}</span>
                                    </div>

                                    <!-- Question Text -->
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Question Text</label>
                                        <textarea wire:model="questions.{{ $index }}.question_text" 
                                                  rows="3"
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                  placeholder="Enter your question here..."></textarea>
                                        @error("questions.{$index}.question_text") 
                                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                                        @enderror
                                    </div>

                                    <!-- Options -->
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Options</label>
                                        <div class="space-y-2">
                                            @foreach($question['options'] as $optionIndex => $option)
                                                <div class="flex items-center space-x-2">
                                                    <input type="radio" 
                                                           wire:model="questions.{{ $index }}.correct_answer" 
                                                           value="{{ $optionIndex }}"
                                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                                    <input type="text" 
                                                           wire:model="questions.{{ $index }}.options.{{ $optionIndex }}"
                                                           class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                           placeholder="Option {{ $optionIndex + 1 }}">
                                                    @if(count($question['options']) > 2)
                                                        <button type="button" 
                                                                wire:click="removeOption({{ $index }}, {{ $optionIndex }})"
                                                                class="text-red-600 hover:text-red-800">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                            </svg>
                                                        </button>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                        
                                        @if(count($question['options']) < 6)
                                            <button type="button" 
                                                    wire:click="addOption({{ $index }})"
                                                    class="mt-2 inline-flex items-center px-3 py-1 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                </svg>
                                                Add Option
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Marks -->
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Marks</label>
                                        <input type="number" 
                                               wire:model="questions.{{ $index }}.marks" 
                                               min="1"
                                               class="w-20 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                        @error("questions.{$index}.marks") 
                                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                                        @enderror
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Save Button -->
                        <div class="flex justify-end mt-8">
                            <button type="submit" 
                                    class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Save Quiz
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
