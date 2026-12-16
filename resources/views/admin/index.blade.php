<x-app-layout>
    <div class="min-h-screen bg-gray-50 px-4 sm:px-6 lg:px-10 py-6 sm:py-8 lg:py-10">
        <div class="max-w-7xl mx-auto">

            <div class="flex items-center justify-between mb-6 sm:mb-8">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                        Административная панель
                    </h1>
                    <p class="text-sm sm:text-base text-gray-500 mt-1">
                        Просмотр и управление заявками пользователей
                    </p>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[1200px] text-left border-collapse">
                        <thead class="bg-gray-50">
                            <tr class="border-b border-gray-200">
                                <th class="px-4 sm:px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    ФИО
                                </th>
                                <th class="px-4 sm:px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Номер автомобиля
                                </th>
                                <th class="px-4 sm:px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Текст заявления
                                </th>
                                <th class="px-4 sm:px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Дата создания
                                </th>
                                <th class="px-4 sm:px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Фото
                                </th>
                                <th class="px-4 sm:px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Статус
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach ($reports as $report)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 sm:px-6 py-4 sm:py-5 text-sm font-medium text-gray-800">
                                        {{ $report->user->lastname ?? '' }}
                                        {{ $report->user->name ?? '' }}
                                        {{ $report->user->middlename ?? '' }}
                                    </td>

                                    <td class="px-4 sm:px-6 py-4 sm:py-5">
                                        <span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg">
                                            {{ $report->number }}
                                        </span>
                                    </td>

                                    <td class="px-4 sm:px-6 py-4 sm:py-5 text-sm text-gray-600 max-w-md">
                                        {{ $report->description }}
                                    </td>

                                    <td class="px-4 sm:px-6 py-4 sm:py-5 text-sm text-gray-600 whitespace-nowrap">
                                        {{ $report->created_at->format('d.m.Y H:i') }}
                                    </td>

                                    <td class="px-4 sm:px-6 py-4 sm:py-5">
                                        @isset($report->path_img)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($report->path_img) }}"
                                                 alt="Фото автомобиля {{ $report->number }}"
                                                 class="w-24 h-16 object-cover rounded-lg border border-gray-200 bg-gray-100">
                                        @else
                                            <div class="w-24 h-16 rounded-lg border border-dashed border-gray-200 bg-gray-50 flex items-center justify-center text-xs text-gray-400">
                                                Нет фото
                                            </div>
                                        @endisset
                                    </td>

                                    <td class="px-4 sm:px-6 py-4 sm:py-5">
                                        <form class="status-form" action="{{ route('reports.status.update', $report->id) }}" method="POST">
                                            @csrf
                                            @method('patch')
                                            <select name="status_id"
                                                    onchange="this.form.submit()"
                                                    class="w-full min-w-[150px] text-sm border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 bg-white text-gray-800 cursor-pointer">
                                                @foreach ($statuses as $status)
                                                    <option value="{{ $status->id }}" {{ $status->id === $report->status_id ? 'selected' : '' }}>
                                                        {{ $status->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="px-4 sm:px-6 py-4 border-t border-gray-100">
                        {{ $reports->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
