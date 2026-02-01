@props(['columns' => 4, 'class' => ''])

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ min($columns, 3) }} xl:grid-cols-{{ $columns }} gap-4 sm:gap-6 {{ $class }}">
    {{ $slot }}
</div>

