<div
    x-data="{ pickerOpen: false }"
    x-on:click.away="pickerOpen = false"
    style="display: flex; flex-wrap: wrap; align-items: center; gap: 6px; padding: 8px 0;"
>
    @foreach ($summary as $emoji => $data)
        <button
            type="button"
            wire:click="toggle('{{ $emoji }}')"
            title="{{ implode(', ', $data['reactor_names']) }}"
            @class([
                'fi-reaction-pill',
                'fi-reaction-active' => $data['reacted_by_current_user'],
            ])
            style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px;
                   border-radius: 9999px; font-size: 14px; line-height: 1.4; cursor: pointer;
                   border: 1px solid; transition: all 150ms;
                   {{ $data['reacted_by_current_user']
                       ? 'background: rgb(59 130 246 / 0.15); border-color: rgb(59 130 246 / 0.4); color: rgb(59 130 246);'
                       : 'background: rgb(107 114 128 / 0.1); border-color: rgb(107 114 128 / 0.25); color: rgb(107 114 128);' }}"
        >
            <span style="font-family: 'Apple Color Emoji','Segoe UI Emoji','Noto Color Emoji',sans-serif;">{{ $emoji }}</span>
            <span style="font-size: 12px; font-weight: 500; min-width: 8px; text-align: center;">{{ $data['count'] }}</span>
        </button>
    @endforeach

    <div style="position: relative;">
        <button
            type="button"
            x-on:click.prevent.stop="pickerOpen = !pickerOpen"
            title="Add reaction"
            style="display: inline-flex; align-items: center; justify-content: center;
                   width: 28px; height: 28px; border-radius: 9999px; font-size: 14px;
                   cursor: pointer; border: 1px dashed rgb(156 163 175 / 0.5);
                   background: transparent; color: rgb(156 163 175); transition: all 150ms;"
            onmouseover="this.style.borderColor='rgb(107 114 128)';this.style.color='rgb(107 114 128)';"
            onmouseout="this.style.borderColor='rgb(156 163 175 / 0.5)';this.style.color='rgb(156 163 175)';"
        >+</button>

        <div
            x-show="pickerOpen"
            x-cloak
            x-transition
            style="position: absolute; bottom: 100%; left: 0; margin-bottom: 4px; z-index: 50;
                   background: white; border: 1px solid rgb(229 231 235); border-radius: 8px;
                   padding: 4px; display: flex; gap: 2px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);"
            class="dark:bg-gray-800 dark:border-gray-700"
        >
            @foreach (config('filament-reactions.allowed', []) as $emoji)
                <button
                    type="button"
                    wire:click="toggle('{{ $emoji }}')"
                    x-on:click="pickerOpen = false"
                    style="padding: 4px 6px; border-radius: 4px; cursor: pointer;
                           font-size: 18px; border: none; background: transparent;
                           line-height: 1; transition: background 150ms;"
                    onmouseover="this.style.background='rgb(243 244 246)';"
                    onmouseout="this.style.background='transparent';"
                >{{ $emoji }}</button>
            @endforeach
        </div>
    </div>
</div>
