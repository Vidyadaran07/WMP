@props([
    'title',
    'value',
    'subtitle' => null,
    'icon' => null,
    'iconBg' => 'bg-gray-100',
])

<div {{ $attributes->merge(['class' => 'kpi-card bg-white rounded-lg shadow-md p-6 flex flex-col justify-between gap-4 h-full min-h-[180px]']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="flex-1">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $title }}</p>
            <p class="mt-3 text-3xl font-bold leading-none text-gray-900">{{ $value }}</p>
        </div>
        <div class="flex-shrink-0 w-16 h-16 {{ $iconBg }} rounded-full flex items-center justify-center">
            {!! $icon !!}
        </div>
    </div>
    @if(!empty($subtitle))
        <p class="text-sm text-gray-500">{{ $subtitle }}</p>
    @endif
</div>


