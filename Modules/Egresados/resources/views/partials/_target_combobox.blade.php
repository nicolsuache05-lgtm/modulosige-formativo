@php
    $targetOptions = [
        ['code' => 'TODOS_EGRESADOS', 'label' => 'Todos los Egresados CEFA', 'value' => 'Todos los Egresados CEFA', 'type' => 'general'],
        ['code' => 'TODO_SIGE', 'label' => 'Todo el personal de SIGE', 'value' => 'Todo el personal de SIGE', 'type' => 'general'],
    ];
    foreach ($programas ?? [] as $idx => $prog) {
        $targetOptions[] = [
            'code' => 'PROG_' . $idx,
            'label' => $prog,
            'value' => $prog,
            'type' => 'programa',
        ];
    }
    foreach ($fichas ?? [] as $idx => $ficha) {
        $targetOptions[] = [
            'code' => 'FICHA_' . $idx,
            'label' => $ficha,
            'value' => $ficha,
            'type' => 'ficha',
        ];
    }
@endphp

<div x-data="{
        dropdownOpen: false,
        targetValue: {{ isset($xModel) && $xModel ? $xModel : "''" }},
        options: {{ json_encode($targetOptions) }},
        get filteredOptions() {
            const q = (this.targetValue || '').trim().toLowerCase();
            if (!q) return this.options;
            return this.options.filter(o => o.label.toLowerCase().includes(q));
        },
        selectOption(item) {
            this.targetValue = item.value;
            @if(isset($xModel) && $xModel)
                {{ $xModel }} = item.value;
            @endif
            this.dropdownOpen = false;
        }
    }"
    @if(isset($xModel) && $xModel)
        x-effect="targetValue = {{ $xModel }} || ''"
    @endif
    class="relative" @click.away="dropdownOpen = false">
    <div class="relative flex items-center">
        <input type="text"
               name="target"
               x-model="targetValue"
               @if(isset($xModel) && $xModel)
                   @input="{{ $xModel }} = targetValue; dropdownOpen = true"
               @else
                   @input="dropdownOpen = true"
               @endif
               @focus="dropdownOpen = true"
               @click="dropdownOpen = true"
               autocomplete="off"
               placeholder="Escribe la ficha, programa o selecciona del desplegable..."
               class="w-full pl-3.5 pr-10 py-2.5 text-xs sm:text-sm bg-gray-50/50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none font-medium text-gray-800 transition">

        <button type="button"
                @click.prevent="dropdownOpen = !dropdownOpen"
                class="absolute right-0 top-0 bottom-0 px-3 flex items-center justify-center text-gray-400 hover:text-[#39A900] transition cursor-pointer"
                title="Desplegar listado">
            <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="dropdownOpen ? 'rotate-180 text-[#39A900]' : ''"></i>
        </button>
    </div>

    <div x-show="dropdownOpen"
         style="display: none;"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1 scale-98"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 -translate-y-1 scale-98"
         class="absolute left-0 right-0 mt-1.5 bg-white border border-gray-200 rounded-2xl shadow-xl z-50 overflow-hidden max-h-60 flex flex-col">

        <div class="px-3 py-2 bg-gray-50 border-b border-gray-100 flex items-center justify-between text-[11px] text-gray-500 font-semibold">
            <span class="flex items-center gap-1.5">
                <i class="fa-solid fa-list-check text-[#39A900]"></i>
                <span>Fichas, Programas y Públicos Disponibles</span>
            </span>
            <span class="text-[10px] text-gray-400" x-text="filteredOptions.length + ' opciones'"></span>
        </div>

        <div class="overflow-y-auto divide-y divide-gray-50 max-h-48">
            <template x-for="item in filteredOptions" :key="item.code">
                <button type="button"
                        @click="selectOption(item)"
                        class="w-full text-left px-3.5 py-2.5 hover:bg-emerald-50/60 transition flex items-center justify-between gap-2 group cursor-pointer"
                        :class="(targetValue === item.value) ? 'bg-emerald-50 font-bold text-[#166534]' : 'text-gray-700'">
                    <div class="flex items-center gap-2 min-w-0">
                        <i class="fa-solid text-xs"
                           :class="item.type === 'general' ? 'fa-users text-[#39A900]' : (item.type === 'programa' ? 'fa-graduation-cap text-gray-400 group-hover:text-[#39A900]' : 'fa-id-card text-gray-400 group-hover:text-[#39A900]')"></i>
                        <span class="text-xs truncate" x-text="item.label"></span>
                    </div>
                </button>
            </template>

            <div x-show="filteredOptions.length === 0" class="p-4 text-center text-xs text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-gray-300 text-base mb-1 block"></i>
                <span>No se encontró ninguna coincidencia. Puedes seguir digitando o limpiar el campo.</span>
            </div>
        </div>
    </div>
</div>
