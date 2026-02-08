<div
    x-data="{ pickerOpen: false }"
    x-on:click.away="pickerOpen = false"
    class="flex flex-wrap items-center gap-1.5 py-2"
>
    @foreach ($summary as $emoji => $data)
        <button
            type="button"
            wire:click="toggle('{{ $emoji }}')"
            title="{{ implode(', ', $data['reactor_names']) }}"
            @class([
                'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-sm leading-snug cursor-pointer border transition-all duration-150',
                'bg-blue-500/15 border-blue-500/40 text-blue-500' => $data['reacted_by_current_user'],
                'bg-gray-500/10 border-gray-500/25 text-gray-500 dark:bg-gray-400/10 dark:border-gray-400/25 dark:text-gray-400' => ! $data['reacted_by_current_user'],
            ])
        >
            <span class="font-emoji">{{ $emoji }}</span>
            <span class="text-xs font-medium min-w-[8px] text-center">{{ $data['count'] }}</span>
        </button>
    @endforeach

    <div class="relative">
        <button
            type="button"
            x-on:click.prevent.stop="pickerOpen = !pickerOpen"
            title="Add reaction"
            class="inline-flex items-center justify-center w-7 h-7 rounded-full text-sm cursor-pointer
                   border border-dashed border-gray-400/50 bg-transparent text-gray-400
                   hover:border-gray-500 hover:text-gray-500
                   dark:border-gray-500/50 dark:text-gray-500
                   dark:hover:border-gray-400 dark:hover:text-gray-400
                   transition-all duration-150"
        >+</button>

        <div
            x-show="pickerOpen"
            x-cloak
            x-transition
            class="absolute bottom-full left-0 mb-1 z-50 rounded-lg p-1 flex gap-0.5 shadow-md
                   bg-white border border-gray-200
                   dark:bg-gray-800 dark:border-gray-700"
        >
            @foreach (config('filament-reactions.allowed', []) as $emoji)
                <button
                    type="button"
                    wire:click="toggle('{{ $emoji }}')"
                    x-on:click="pickerOpen = false"
                    class="px-1.5 py-1 rounded cursor-pointer text-lg border-none bg-transparent leading-none
                           transition-colors duration-150
                           hover:bg-gray-100 dark:hover:bg-gray-700"
                >{{ $emoji }}</button>
            @endforeach
        </div>
    </div>
</div>
