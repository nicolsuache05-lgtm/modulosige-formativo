@php
    $comboItems = collect($items ?? [])->map(fn($v) => trim((string) $v))->filter()->unique()->values()->all();
@endphp

<div x-data="{
        open: false,
        val: {{ isset($xModel) && $xModel ? $xModel : "''" }},
        items: {{ json_encode($comboItems) }},
        get filtered() {
            const q = (this.val || '').trim().toLowerCase();
            if (!q) return this.items;
            return this.items.filter(i => i.toLowerCase().includes(q));
        },
        pick(item) {
            this.val = item;
            @if(isset($xModel) && $xModel)
                {{ $xModel }} = item;
            @endif
            this.open = false;
        }
    }"
    @if(isset($xModel) && $xModel)
        x-effect="val = {{ $xModel }} || ''"
    @endif
    class="relative" @click.away="open = false">
    <div class="relative flex items-center">
        <input type="text"
               name="{{ $name }}"
               x-model="val"
               @if(isset($xModel) && $xModel)
                   @input="{{ $xModel }} = val; open = true"
               @else
                   @input="open = true"
               @endif
               @focus="open = true"
               @click="open = true"
               @if($required ?? false) required @endif
               autocomplete="off"
               placeholder="{{ $placeholder ?? 'Escribe o selecciona...' }}"
               class="w-full pl-3.5 pr-9 py-2.5 text-sm bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none transition font-medium">
        <button type="button"
                @click.prevent="open = !open"
                class="absolute right-0 top-0 bottom-0 px-3 flex items-center justify-center text-gray-400 hover:text-[#39A900] transition cursor-pointer">
            <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="open ? 'rotate-180 text-[#39A900]' : ''"></i>
        </button>
    </div>

    <div x-show="open"
         style="display: none;"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1 scale-98"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 -translate-y-1 scale-98"
         class="absolute left-0 right-0 mt-1.5 bg-white border border-gray-200 rounded-2xl shadow-xl z-50 overflow-hidden max-h-56 flex flex-col">
        <div class="px-3 py-2 bg-gray-50 border-b border-gray-100 flex items-center justify-between text-[11px] text-gray-500 font-semibold">
            <span class="flex items-center gap-1.5">
                <i class="fa-solid {{ $icon ?? 'fa-list' }} text-[#39A900]"></i>
                <span>{{ $headerLabel ?? 'Opciones' }}</span>
            </span>
            <span class="text-[10px] text-gray-400" x-text="filtered.length"></span>
        </div>
        <div class="overflow-y-auto divide-y divide-gray-50 max-h-44">
            <template x-for="item in filtered" :key="item">
                <button type="button"
                        @click="pick(item)"
                        class="w-full text-left px-3.5 py-2 hover:bg-emerald-50/60 transition flex items-center gap-2 cursor-pointer"
                        :class="val === item ? 'bg-emerald-50 font-bold text-[#166534]' : 'text-gray-700'">
                    <i class="fa-solid {{ $icon ?? 'fa-circle-dot' }} text-[11px]" :class="val === item ? 'text-[#39A900]' : 'text-gray-400'"></i>
                    <span class="text-xs truncate" x-text="item"></span>
                </button>
            </template>
            <div x-show="filtered.length === 0" class="p-3 text-center text-xs text-gray-400">
                Puedes escribir un valor personalizado.
            </div>
        </div>
    </div>
</div>
