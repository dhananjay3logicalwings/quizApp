<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-5">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
        <div class="w-full p-4 text-center bg-white border border-gray-200 shadow-sm sm:p-8">
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg bg-white">
                <div class="flex justify-between items-center p-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-700">My Quiz Results</h2>
                </div>
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 mt-5">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                #
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Quiz Name
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Attempt ID
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Number Of Questions
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Total Score
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Score
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($quizResult as $key => $list)
                        <tr class="odd:bg-white even:bg-gray-50 border-b border-gray-200">
                            <td scope="col" class="px-6 py-3">{{++$key}}</td>
                            <td scope="col" class="px-6 py-3">{{$list->quiz->name}}</td>
                            <td scope="col" class="px-6 py-3">{{$list->attemptID}}</td>
                            <td scope="col" class="px-6 py-3">{{$list->quiz->number_of_questions}}</td>
                            <td scope="col" class="px-6 py-3">{{ $list->quiz->questions->sum('marks') }}</td>
                            <td scope="col" class="px-6 py-3">{{ $list->score }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-3 p-3">
                    {{ $quizResult->links() }}
                </div>
            </div>
        </div>
    </div>
</div>