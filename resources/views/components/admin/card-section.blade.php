@props(['tabs' => [], 'defaultTab' => null])

<div x-data="{ activeTab: '{{ $defaultTab ?? ($tabs[0]['id'] ?? 'tab1') }}' }">
    <div class="border-b border-gray-200 mb-4">
        <nav class="flex space-x-4 -mb-px overflow-x-auto">
            @foreach($tabs as $tab)
            <button @click="activeTab = '{{ $tab['id'] }}'" 
                    :class="activeTab === '{{ $tab['id'] }}' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 whitespace-nowrap"
                    type="button">
                {{ $tab['label'] }}
                @if(isset($tab['badge']) && $tab['badge'])
                <span class="ml-2 bg-gray-100 text-gray-600 py-0.5 px-2 rounded-full text-xs font-semibold">{{ $tab['badge'] }}</span>
                @endif
            </button>
            @endforeach
        </nav>
    </div>
    <div>
        @foreach($tabs as $tab)
        <div x-show="activeTab === '{{ $tab['id'] }}'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            {!! $tab['content'] !!}
        </div>
        @endforeach
    </div>
</div>

