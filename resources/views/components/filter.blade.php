@props(['status', 'sort', 'statuses'])

<div class="bg-white rounded-xl">

    <div class="mb-6">

        <h3 class="text-sm font-semibold text-gray-700 mb-3">
            Сортировка по дате
        </h3>

        <div class="flex gap-3">

            <a href="{{ route('reports', ['sort' => 'desc', 'status' => $status]) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition
               {{ $sort == 'desc' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Сначала новые
            </a>

            <a href="{{ route('reports', ['sort' => 'asc', 'status' => $status]) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition
               {{ $sort == 'asc' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Сначала старые
            </a>

        </div>
    </div>

    <div>

        <h3 class="text-sm font-semibold text-gray-700 mb-3">
            Статус заявки
        </h3>

        <div class="flex flex-wrap gap-2">

            <a href="{{ route('reports', ['sort' => $sort]) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition
               {{ !$status ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Все
            </a>

            @foreach ($statuses as $itemStatus)

                <a href="{{ route('reports', ['sort' => $sort, 'status' => $itemStatus->id]) }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition
                   {{ $status == $itemStatus->id ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">

                    {{ $itemStatus->name }}

                </a>

            @endforeach

        </div>
    </div>

</div>