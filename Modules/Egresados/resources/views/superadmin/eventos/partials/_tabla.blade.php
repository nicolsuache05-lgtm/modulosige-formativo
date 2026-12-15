<!-- ============================================== -->
<!-- 2. FILTROS Y TABLA DE EVENTOS (2/3 DEL GRID) -->
<!-- ============================================== -->
<div class="lg:col-span-2 space-y-4">
    
    <!-- Card de Filtros Interactivos (Identidad SENA ERP) -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-100 shadow-xs space-y-3.5">
        <div class="flex items-center justify-between pb-2 border-b border-gray-50">
            <span class="text-xs font-bold text-[#00131E] uppercase tracking-wider flex items-center gap-1.5">
                <i class="fa-solid fa-sliders text-[#39A900]"></i>
                Filtros de Búsqueda Rápida
            </span>
            <span class="text-[11px] text-gray-400">Filtrado en tiempo real</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Buscar Evento</label>
                <div class="relative">
                    <input type="text" 
                           id="eventSearchInput" 
                           onkeyup="filterEventsTable()" 
                           placeholder="Buscar por ID, nombre o lugar..." 
                           class="w-full pl-8 pr-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium text-gray-800 focus:bg-white focus:border-[#39A900] focus:ring-2 focus:ring-[#39A900]/20 outline-none transition">
                    <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2.5 text-gray-400 text-xs"></i>
                </div>
            </div>

            @php
                $baseTipos = ['Feria Laboral', 'Taller', 'Encuentro Institucional', 'Concurso', 'Conferencia'];
                $extraTipos = collect($eventos ?? [])->map(fn($e) => trim((string)(is_array($e) ? ($e['tipo'] ?? '') : ($e->tipo ?? ''))))->filter(fn($t) => $t !== '' && !in_array($t, $baseTipos, true))->unique()->values();
                $filterTypeOptions = array_merge(
                    [['value' => '', 'label' => 'Todos los tipos', 'icon' => 'fa-layer-group']],
                    array_map(fn($t) => ['value' => $t, 'label' => $t, 'icon' => 'fa-tag'], $baseTipos),
                    $extraTipos->map(fn($t) => ['value' => $t, 'label' => $t, 'icon' => 'fa-tag'])->all()
                );
            @endphp
            <div class="relative" x-data="{ open: false, selected: '', options: @js($filterTypeOptions) }" @sige-event-reset.window="selected = ''; open = false" @click.away="open = false" @keydown.escape="open = false; $refs.trigger.focus()">
                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1" for="eventTypeFilter-trigger">Tipo de Evento</label>
                <input type="hidden" id="eventTypeFilter" :value="selected">
                <button id="eventTypeFilter-trigger" x-ref="trigger" type="button" @click="open = !open" :aria-expanded="open.toString()" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium text-gray-700 flex items-center justify-between gap-2 hover:border-emerald-600 focus:border-emerald-600 outline-none transition">
                    <span x-text="options.find(o => o.value === selected).label"></span><i class="fa-solid fa-chevron-down text-[10px] text-gray-400 transition-transform" :class="open ? 'rotate-180 text-emerald-600' : ''"></i>
                </button>
                <div x-show="open" x-transition style="display:none" class="absolute left-0 right-0 mt-1.5 bg-white border border-gray-200 rounded-2xl shadow-xl z-50 overflow-hidden">
                    <div class="px-3 py-2 bg-gray-50 border-b border-gray-100 flex justify-between gap-1 text-[11px] text-gray-500 font-semibold"><span><i class="fa-solid fa-list-check text-[#39A900] mr-1"></i> Tipos disponibles</span><span x-text="options.length + ' opciones'"></span></div>
                    <template x-for="item in options" :key="item.value">
                        <button type="button" @click="selected = item.value; open = false; $nextTick(() => { filterEventsTable(); $refs.trigger.focus(); })" :aria-pressed="(selected === item.value).toString()" class="w-full text-left px-3 py-2.5 text-xs flex items-center gap-2 hover:bg-emerald-50 transition" :class="selected === item.value ? 'bg-emerald-50 font-bold text-emerald-800' : 'text-gray-700'">
                            <i class="fa-solid" :class="[item.icon, item.value === 'CANCELADO' ? 'text-red-500' : 'text-[#39A900]']"></i><span class="flex-1" x-text="item.label"></span><i x-show="selected === item.value" class="fa-solid fa-check text-[#39A900]"></i>
                        </button>
                    </template>
                </div>
            </div>

            <div class="relative" x-data="{ open: false, selected: '', options: [{'value': '', 'label': 'Todos los estados', 'icon': 'fa-layer-group'}, {'value': 'PROGRAMADO', 'label': 'Programados', 'icon': 'fa-calendar-check'}, {'value': 'REALIZADO', 'label': 'Realizados', 'icon': 'fa-check-circle'}, {'value': 'EN CURSO', 'label': 'En Curso', 'icon': 'fa-clock'}, {'value': 'CANCELADO', 'label': 'Cancelados', 'icon': 'fa-circle-xmark'}] }" @sige-event-reset.window="selected = ''; open = false" @click.away="open = false" @keydown.escape="open = false; $refs.trigger.focus()">
                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1" for="eventStatusFilter-trigger">Estado</label>
                <input type="hidden" id="eventStatusFilter" :value="selected">
                <button id="eventStatusFilter-trigger" x-ref="trigger" type="button" @click="open = !open" :aria-expanded="open.toString()" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium text-gray-700 flex items-center justify-between gap-2 hover:border-emerald-600 focus:border-emerald-600 outline-none transition">
                    <span x-text="options.find(o => o.value === selected).label"></span><i class="fa-solid fa-chevron-down text-[10px] text-gray-400 transition-transform" :class="open ? 'rotate-180 text-emerald-600' : ''"></i>
                </button>
                <div x-show="open" x-transition style="display:none" class="absolute left-0 right-0 mt-1.5 bg-white border border-gray-200 rounded-2xl shadow-xl z-50 overflow-hidden">
                    <div class="px-3 py-2 bg-gray-50 border-b border-gray-100 flex justify-between gap-1 text-[11px] text-gray-500 font-semibold"><span><i class="fa-solid fa-list-check text-[#39A900] mr-1"></i> Estados disponibles</span><span x-text="options.length + ' opciones'"></span></div>
                    <template x-for="item in options" :key="item.value">
                        <button type="button" @click="selected = item.value; open = false; $nextTick(() => { filterEventsTable(); $refs.trigger.focus(); })" :aria-pressed="(selected === item.value).toString()" class="w-full text-left px-3 py-2.5 text-xs flex items-center gap-2 hover:bg-emerald-50 transition" :class="selected === item.value ? 'bg-emerald-50 font-bold text-emerald-800' : 'text-gray-700'">
                            <i class="fa-solid" :class="[item.icon, item.value === 'CANCELADO' ? 'text-red-500' : 'text-[#39A900]']"></i><span class="flex-1" x-text="item.label"></span><i x-show="selected === item.value" class="fa-solid fa-check text-[#39A900]"></i>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- Botones Filtrar y Limpiar -->
        <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
            <button type="button" onclick="filterEventsTable()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-[#00131E] hover:bg-[#39A900] text-white text-xs font-bold rounded-xl transition shadow-xs cursor-pointer">
                <i class="fa-solid fa-filter"></i>
                <span>Filtrar</span>
            </button>
            <button type="button" onclick="clearEventsFilter(); window.dispatchEvent(new Event('sige-event-reset'))" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition shadow-xs cursor-pointer" title="Limpiar y restablecer filtros">
                <i class="fa-solid fa-rotate-left"></i>
                <span>Limpiar</span>
            </button>
        </div>
    </div>

    <!-- Tabla Principal de Eventos -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
        
        <div class="p-4 sm:p-5 border-b border-gray-100 flex items-center justify-between bg-white">
            <div>
                <h3 class="text-xs sm:text-sm font-bold text-[#00131E] uppercase tracking-wider flex items-center gap-1.5">
                    <i class="fa-solid fa-calendar-check text-[#39A900]"></i>
                    Listado de Todos los Eventos
                </h3>
                <p class="text-[11px] text-gray-400 mt-0.5">Haz clic en una fila para ver su desglose, gestionar asistentes o enviar invitaciones.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm border-collapse" id="eventosTable" data-record-pagination="event-row">
                <thead>
                    <tr class="bg-[#FAFCF9] border-b border-gray-100 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">ID</th>
                        <th class="py-3.5 px-4">Evento</th>
                        <th class="py-3.5 px-4">Tipo</th>
                        <th class="py-3.5 px-4">Fecha</th>
                        <th class="py-3.5 px-4">Estado</th>
                        <th class="py-3.5 px-4">Registro / Cupo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($eventos as $index => $item)
                        @php
                            $jsonData = json_encode($item);
                            $statusUpper = strtoupper($item['status'] ?? '');
                            $statusClass = match($statusUpper) {
                                'REALIZADO' => 'bg-[#001A29] text-[#62E31D] border-[#001A29]',
                                'PROGRAMADO' => 'bg-[#EAF7EE] text-[#166534] border-[#BBF7D0]',
                                'EN CURSO' => 'bg-emerald-100/70 text-emerald-900 border-emerald-300',
                                'CANCELADO' => 'bg-red-50 text-red-700 border-red-200',
                                default => 'bg-gray-50 text-gray-700 border-gray-200',
                            };
                        @endphp
                        <tr class="event-row transition cursor-pointer hover:bg-[#F4FAF5] {{ $index === 0 ? 'bg-emerald-50/50 font-medium' : '' }}" 
                            id="evt-row-{{ $item['id'] }}"
                            data-id="{{ $item['id'] }}"
                            data-title="{{ $item['title'] }}"
                            data-type="{{ $item['type'] }}"
                            data-status="{{ $item['status'] }}"
                            onclick="selectEvento({{ $jsonData }}, 'evt-row-{{ $item['id'] }}')">
                            
                            <td class="py-3.5 px-4 font-bold text-[#00131E] whitespace-nowrap">
                                {{ $item['id'] }}
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-bold text-gray-900">{{ $item['title'] }}</div>
                                <div class="text-[11.5px] text-gray-500 flex items-center gap-1 mt-0.5">
                                    <i class="fa-solid fa-location-dot text-[10px] text-[#39A900]"></i>
                                    <span>{{ $item['location'] }}</span>
                                </div>
                            </td>

                            <td class="py-3.5 px-4 text-xs text-gray-600 font-medium whitespace-nowrap">
                                {{ $item['type'] }}
                            </td>

                            <td class="py-3.5 px-4 text-xs text-gray-600 whitespace-nowrap">
                                {{ $item['date'] }}
                            </td>

                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10.5px] font-extrabold border {{ $statusClass }}">
                                    {{ $item['status'] }}
                                </span>
                                @if($item['auto_cerrado'] ?? false)
                                    <span class="block text-[9.5px] text-gray-400 font-medium mt-0.5" title="Concluido automáticamente según calendario">
                                        <i class="fa-solid fa-clock-rotate-left text-[8.5px]"></i> Concluido
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 min-w-[120px]">
                                <div class="space-y-1">
                                    <div class="text-[11px] font-bold text-gray-700 flex justify-between">
                                        <span>{{ $item['registrados'] }} / {{ $item['cupo'] }}</span>
                                        <span class="text-[#166534] font-extrabold">{{ $item['rate'] }}</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-gradient-to-r from-[#001A29] to-[#39A900] h-1.5 rounded-full" style="width: {{ $item['rate_num'] }}%;"></div>
                                    </div>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400 text-xs sm:text-sm">
                                No hay eventos programados en este momento.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
