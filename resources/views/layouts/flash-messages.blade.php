
@if (session('success'))
    <div id="alert-success" class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border border-green-200" role="alert">
        <svg class="shrink-0 w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 0a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm4.3 7.7-5 5a1 1 0 0 1-1.4 0l-2.2-2.2a1 1 0 0 1 1.4-1.4l1.5 1.5 4.3-4.3a1 1 0 0 1 1.4 1.4Z"/>
        </svg>

        <span class="ms-3 text-sm font-medium">
            {{ session('success') }}
        </span>

        <button type="button" onclick="this.parentElement.remove()" class="ms-auto p-1.5 rounded-lg hover:bg-green-200">
            ✕
        </button>
    </div>
@endif

@if (session('error'))
    <div id="alert-error" class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
        <span class="font-medium me-2">Ошибка!</span>
        <span class="text-sm">{{ session('error') }}</span>

        <button type="button" onclick="this.parentElement.remove()" class="ms-auto">✕</button>
    </div>
@endif

@if (session('warning'))
    <div class="flex items-center p-4 mb-4 text-yellow-800 rounded-lg bg-yellow-50 border border-yellow-200" role="alert">
        <span class="font-medium me-2">Внимание!</span>
        <span class="text-sm">{{ session('warning') }}</span>

        <button type="button" onclick="this.parentElement.remove()" class="ms-auto">✕</button>
    </div>
@endif

@if (session('info'))
    <div class="flex items-center p-4 mb-4 text-blue-800 rounded-lg bg-blue-50 border border-blue-200" role="alert">
        <span class="font-medium me-2">Информация:</span>
        <span class="text-sm">{{ session('info') }}</span>

        <button type="button" onclick="this.parentElement.remove()" class="ms-auto">✕</button>
    </div>
@endif

@if ($errors->any())
    <div class="p-4 mb-4 text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
        <div class="font-medium mb-2">При заполнении формы возникли ошибки:</div>

        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif