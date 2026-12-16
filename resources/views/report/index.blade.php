<x-app-layout>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <div class="min-h-screen bg-gray-50 px-10 py-10" x-data="{ modalImg: null }">

        <div class="max-w-7xl mx-auto">

            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        Заявки
                    </h1>
                    <p class="text-gray-500 mt-1">
                        Просмотр и управление заявками
                    </p>
                </div>

                <a href="{{ route('reports.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg font-medium transition">
                    + Создать заявку
                </a>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-5 mb-8">

                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-gray-800">
                        Фильтрация
                    </h2>

                    <span class="text-sm text-gray-400">
                        Настройте параметры поиска
                    </span>
                </div>

                <x-filter :sort="$sort" :status="$status" :statuses="$statuses"></x-filter>

            </div>

            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900">
                    Все заявки
                </h2>

                <span class="text-sm text-gray-500">
                    Найдено: {{ $reports->total() }}
                </span>
            </div>

            @forelse ($reports as $report)

                <div class="bg-white border border-gray-200 rounded-xl px-6 py-5 mb-3 hover:border-blue-300 transition">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">

                        <div class="flex items-start gap-5 flex-1 min-w-0">

                            @if($report->path_img)
                                @php $imgUrl = \Illuminate\Support\Facades\Storage::url($report->path_img); @endphp
                                <button type="button"
                                        @click="modalImg = '{{ $imgUrl }}'"
                                        class="group relative w-28 h-20 rounded-lg overflow-hidden border border-gray-200 bg-gray-100 shrink-0 focus:outline-none">
                                    <img src="{{ $imgUrl }}"
                                         alt="Фото к заявке №{{ $report->number }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                                    <span class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition flex items-center justify-center">
                                        <span class="opacity-0 group-hover:opacity-100 text-[11px] font-medium text-white bg-black/60 px-2 py-0.5 rounded transition">
                                            Открыть
                                        </span>
                                    </span>
                                </button>
                            @else
                                <div class="w-28 h-20 rounded-lg border border-dashed border-gray-200 bg-gray-50 flex items-center justify-center text-xs text-gray-400 shrink-0">
                                    Без фото
                                </div>
                            @endif

                            <div class="flex-1 min-w-0">

                                <div class="flex items-center gap-3 mb-2">

                                    <h3 class="text-lg font-semibold text-gray-900">
                                        Номер автомобиля: {{ $report->number }}
                                    </h3>

                                    <x-status :type="$report->status->id ?? 'default'">
                                        {{ $report->status->name ?? 'No status' }}
                                    </x-status>

                                </div>

                                <p class="text-sm text-gray-400 mb-2">
                                    {{ \Carbon\Carbon::parse($report->created_at)->translatedFormat('j F Y h:i') }}
                                </p>

                                <p class="text-gray-600 text-sm leading-relaxed">
                                    {{ $report->description }}
                                </p>

                            </div>

                        </div>

                        <div class="flex items-center gap-2 shrink-0">

                            <a href="{{ route('reports.edit', $report->id) }}"
                               class="px-4 py-2 text-sm font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                                Изменить
                            </a>

                            <form action="{{ route('reports.destroy', $report->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Удалить заявку?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="px-4 py-2 text-sm font-medium text-gray-500 bg-gray-100 hover:bg-red-50 hover:text-red-600 rounded-lg transition">
                                    Удалить
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <div class="bg-white border border-gray-200 rounded-xl py-16 text-center">

                    <h3 class="text-lg font-semibold text-gray-800 mb-2">
                        Заявок пока нет
                    </h3>

                    <p class="text-gray-500 text-sm mb-5">
                        Создайте первую заявку, чтобы она появилась здесь.
                    </p>

                    <a href="{{ route('reports.create') }}"
                       class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition">
                        Создать заявку
                    </a>

                </div>

            @endforelse

            <div class="mt-6">
                {{ $reports->appends(request()->query())->links() }}
            </div>

        </div>

    </div>

</x-app-layout>
