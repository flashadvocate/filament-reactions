<div
    x-data="{
        pickerOpen: false,
        get dark() { return document.documentElement.matches('.dark') }
    }"
    x-on:click.away="pickerOpen = false"
    style="display: flex; flex-wrap: wrap; align-items: center; gap: 6px; padding: 8px 0;"
>
    @foreach ($summary as $emoji => $data)
        <button
            type="button"
            wire:click="toggle('{{ $emoji }}')"
            title="{{ implode(', ', $data['reactor_names']) }}"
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

    <div style="display: inline-flex; align-items: center; gap: 2px;">
        <button
            type="button"
            x-on:click.prevent.stop="pickerOpen = !pickerOpen"
            title="Add reaction"
            :style="'display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 9999px; font-size: 14px; cursor: pointer; transition: all 150ms; background: transparent;'
                + (dark
                    ? 'border: 1px dashed rgb(107 114 128 / 0.5); color: rgb(156 163 175);'
                    : 'border: 1px dashed rgb(156 163 175 / 0.5); color: rgb(156 163 175);')"
            @mouseenter="$el.style.background = dark ? 'rgb(107 114 128 / 0.15)' : 'rgb(107 114 128 / 0.1)'; $el.style.borderColor = dark ? 'rgb(156 163 175 / 0.6)' : 'rgb(107 114 128 / 0.5)'"
            @mouseleave="$el.style.background = 'transparent'; $el.style.borderColor = dark ? 'rgb(107 114 128 / 0.5)' : 'rgb(156 163 175 / 0.5)'"
        >+</button>

        @foreach (config('filament-reactions.allowed', []) as $emoji)
            <button
                type="button"
                x-show="pickerOpen"
                x-cloak
                wire:click="toggle('{{ $emoji }}')"
                x-on:click="pickerOpen = false"
                :style="'padding: 4px 6px; border-radius: 4px; cursor: pointer; font-size: 18px; border: none; background: transparent; line-height: 1; transition: background 150ms;'"
                @mouseenter="$el.style.background = dark ? 'rgb(55 65 81)' : 'rgb(243 244 246)'"
                @mouseleave="$el.style.background = 'transparent'"
            >{{ $emoji }}</button>
        @endforeach
    </div>
</div>
