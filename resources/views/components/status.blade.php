@props(['type'])

@php
$classes = match ((string) $type) {
    '1' => 'bg-blue-50 text-blue-700 border-blue-200',
    '2' => 'bg-green-50 text-green-700 border-green-200',
    '3' => 'bg-red-50 text-red-700 border-red-200',
    default => 'bg-gray-100 text-gray-600 border-gray-200',
};
@endphp

<div class="flex items-center gap-2">
    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $classes }}">
        <span class="w-1.5 h-1.5 rounded-full bg-current mr-2"></span>
        {{ $slot }}
    </span>
</div>