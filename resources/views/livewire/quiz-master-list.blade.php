<div class="relative overflow-x-auto shadow-md sm:rounded-lg bg-white">
    <div class="flex justify-between items-center p-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-700">Quiz List</h2>
        <a wire:navigate href="{{ route('quiz.create') }}"
            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200"
            style="background-color: #059669; color: white; border: none; cursor: pointer;">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Add New Quiz
        </a>
    </div>
    <div class="grid grid-cols-4 justify-between p-4 border-b border-gray-200">
        <div class="col-span-2">
            <input type="text"
            wire:model.live.debounce.500ms="search"
            placeholder="filters...."
            class="flex-1 min-w-0 block w-full px-3 py-2 border border-gray-300 rounded-l-md bg-gray-50 text-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
        </div>
    </div>

    <table class="w-full text-sm text-left rtl:text-right text-gray-500 mt-5">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3">
                    #
                </th>
                <th scope="col" class="px-6 py-3">
                    Name
                </th>
                <th scope="col" class="px-6 py-3">
                    Number Of questions
                </th>
                <th scope="col" class="px-6 py-3">
                    Created By
                </th>
                <th scope="col" class="px-6 py-3">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($quizList as $key => $list)
            <tr class="odd:bg-white even:bg-gray-50 border-b border-gray-200">
                <td scope="col" class="px-6 py-3">{{++$key}}</td>
                <td scope="col" class="px-6 py-3">{{$list->name}}</td>
                <td scope="col" class="px-6 py-3">{{$list->number_of_questions}}</td>
                <td scope="col" class="px-6 py-3">{{$list->creator->name ?? '-'}}</td>
                <td scope="col" class="px-6 py-3">
                    <div class="flex space-x-2">
                        <a wire:navigate href="{{ route('quiz.take', $list) }}"
                            class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Apply
                        </a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-3 p-3">
        {{ $quizList->links() }}
    </div>
</div>