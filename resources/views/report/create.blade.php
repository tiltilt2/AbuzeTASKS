<x-app-layout>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <div class="min-h-screen bg-gray-50 px-6 py-12">

        <div class="max-w-2xl mx-auto">

            <div class="mb-8">
                <a href="{{ route('reports') }}"
                   class="text-sm text-blue-600 hover:text-blue-800">
                    ← Назад к заявкам
                </a>

                <h1 class="text-3xl font-bold text-gray-900 mt-4">
                    Создание заявки
                </h1>

                <p class="text-gray-500 mt-2">
                    Заполните информацию для создания новой заявки.
                </p>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">

                <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="mb-6">
                        <label for="number" class="block text-sm font-semibold text-gray-700 mb-2">
                            Номер автомобиля
                        </label>

                        <input
                            type="text"
                            id="number"
                            name="number"
                            value="{{ old('number') }}"
                            placeholder="Введите номер автомобиля"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition"
                        >

                        @error('number')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            Описание заявки
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="6"
                            placeholder="Опишите заявку..."
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition resize-none"
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8">
                        <label for="path_img" class="block text-sm font-semibold text-gray-700 mb-2">
                            Изображение (необязательно)
                        </label>

                        <input
                            type="file"
                            id="path_img"
                            name="path_img"
                            accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                            class="w-full text-sm text-gray-600 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition file:mr-4 file:py-3 file:px-4 file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100"
                        >

                        <p class="text-xs text-gray-400 mt-1.5">
                            JPG, PNG, GIF или WEBP, до 2 МБ.
                        </p>

                        @error('path_img')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-6">

                        <a href="{{ route('reports') }}"
                           class="px-5 py-2.5 rounded-lg text-gray-600 bg-gray-100 hover:bg-gray-200 font-medium transition">
                            Отмена
                        </a>

                        <button
                            type="submit"
                            class="px-6 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium transition">
                            Создать заявку
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</x-app-layout>
