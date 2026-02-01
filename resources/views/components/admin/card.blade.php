@props(['title', 'collapsible' => false, 'defaultCollapsed' => false, 'id' => null, 'class' => ''])

<div class="bg-white border border-gray-200 rounded-xl shadow-sm {{ $class }}" 
     @if($collapsible && $id) 
     x-data="{ 
         isCollapsed: localStorage.getItem('admin-card-{{ $id }}') === 'true' || {{ $defaultCollapsed ? 'true' : 'false' }},
         toggle() { 
             this.isCollapsed = !this.isCollapsed; 
             localStorage.setItem('admin-card-{{ $id }}', this.isCollapsed); 
         }
     }"
     @endif>
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
            @if($collapsible)
            <button @click="toggle()" class="text-gray-400 hover:text-gray-600 transition" type="button" aria-label="Toggle {{ $title }}">
                <svg class="w-5 h-5 transform transition-transform duration-200" 
                     :class="{ 'rotate-180': isCollapsed }" 
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            @endif
        </div>
        <div @if($collapsible) x-show="!isCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @endif>
            {{ $slot }}
        </div>
    </div>
</div>

