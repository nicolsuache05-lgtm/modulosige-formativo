<!-- ============================================== -->
<!-- 2. FILTROS Y TABLA DE REPORTES (2/3 DEL GRID) -->
<!-- ============================================== -->
<div class="lg:col-span-2 space-y-4">

    <!-- Card de Filtros Interactivos -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-100 shadow-xs space-y-3.5">
        <div class="flex items-center justify-between pb-2 border-b border-gray-50">
            <span class="text-xs font-bold text-[#00131E] uppercase tracking-wider flex items-center gap-1.5">
                <i class="fa-solid fa-sliders text-[#39A900]"></i>
                Filtros de Búsqueda Rápida
            </span>
            <span class="text-[11px] text-gray-400">Filtrado en tiempo real</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @php
                $reportProgramOptions = [['label' => 'Todos los programas', 'value' => '']];
                $availablePrograms = $programs ?? \Modules\Egresados\Http\Controllers\ReportesController::getApprenticePrograms();
                foreach ($availablePrograms as $progItem) {
                    $cleanName = trim(is_object($progItem) ? ($progItem->name ?? '') : (string) $progItem);
                    if ($cleanName !== '') {
                        $reportProgramOptions[] = ['label' => $cleanName, 'value' => $cleanName];
                    }
                }
            @endphp
            <div x-data="{
                    openProg: false,
                    searchProg: '',
                    selectedProg: '',
                    options: {{ json_encode($reportProgramOptions) }},
                    get filtered() {
                        const q = (this.searchProg || '').trim().toLowerCase();
                        if (!q) return this.options;
                        return this.options.filter(o => o.label.toLowerCase().includes(q));
                    },
                    pick(item) {
                        this.selectedProg = item.value;
                        this.searchProg = item.value ? item.label : '';
                        this.openProg = false;
                        $nextTick(() => applyFilters());
                    }
                }" class="relative" @click.away="openProg = false">
                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Programa</label>
                <input type="hidden" id="filterPrograma" :value="selectedProg">
                <div class="relative flex items-center">
                    <input type="text"
                           x-model="searchProg"
                           @focus="openProg = true"
                           @click="openProg = true"
                           @input="openProg = true; if (!searchProg.trim()) { selectedProg = ''; $nextTick(() => applyFilters()); }"
                           autocomplete="off"
                           placeholder="Todos los programas..."
                           class="w-full pl-3 pr-8 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium text-gray-700 focus:bg-white focus:border-emerald-600 outline-none transition">
                    <button type="button" @click.prevent="openProg = !openProg" class="absolute right-0 top-0 bottom-0 px-2.5 flex items-center justify-center text-gray-400 hover:text-emerald-600 transition cursor-pointer">
                        <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200" :class="openProg ? 'rotate-180 text-emerald-600' : ''"></i>
                    </button>
                </div>
                <div x-show="openProg" style="display: none;"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1 scale-98"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 -translate-y-1 scale-98"
                     class="absolute left-0 right-0 mt-1.5 bg-white border border-gray-200 rounded-2xl shadow-xl z-50 overflow-hidden max-h-60 flex flex-col">
                    <div class="px-3 py-2 bg-gray-50 border-b border-gray-100 flex items-center justify-between text-[11px] text-gray-500 font-semibold">
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-graduation-cap text-emerald-600"></i> Programas</span>
                        <span class="text-[10px] text-gray-400" x-text="filtered.length + ' opciones'"></span>
                    </div>
                    <div class="overflow-y-auto divide-y divide-gray-50 max-h-48">
                        <template x-for="item in filtered" :key="item.value + item.label">
                            <button type="button" @click="pick(item)"
                                    class="w-full text-left px-3 py-2 hover:bg-emerald-50/60 transition flex items-center gap-2 cursor-pointer"
                                    :class="selectedProg === item.value ? 'bg-emerald-50 font-bold text-emerald-800' : 'text-gray-700'">
                                <i class="fa-solid text-[11px]" :class="item.value === '' ? 'fa-users text-emerald-600' : 'fa-graduation-cap text-gray-400'"></i>
                                <span class="text-xs truncate" x-text="item.label"></span>
                            </button>
                        </template>
                        <div x-show="filtered.length === 0" class="p-3 text-center text-xs text-gray-400">
                            No se encontró ningún programa.
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative" x-data="{ open: false, selected: '', options: [{'value': '', 'label': 'Todos los tipos', 'icon': 'fa-layer-group'}, {'value': 'EMPLEABILIDAD', 'label': 'Empleabilidad', 'icon': 'fa-briefcase'}, {'value': 'SEGUIMIENTO', 'label': 'Seguimiento', 'icon': 'fa-list-check'}, {'value': 'ENCUESTAS', 'label': 'Encuestas', 'icon': 'fa-square-poll-vertical'}, {'value': 'DIRECTORIO', 'label': 'Directorio', 'icon': 'fa-address-book'}] }" @click.away="open = false" @keydown.escape="open = false; $refs.trigger.focus()">
                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1" for="filterTipo-trigger">Tipo de Reporte</label>
                <input type="hidden" id="filterTipo" :value="selected">
                <button id="filterTipo-trigger" x-ref="trigger" type="button" @click="open = !open" :aria-expanded="open.toString()" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium text-gray-700 flex items-center justify-between gap-2 hover:border-emerald-600 focus:border-emerald-600 outline-none transition">
                    <span x-text="options.find(o => o.value === selected).label"></span><i class="fa-solid fa-chevron-down text-[10px] text-gray-400 transition-transform" :class="open ? 'rotate-180 text-emerald-600' : ''"></i>
                </button>
                <div x-show="open" x-transition style="display:none" class="absolute left-0 right-0 mt-1.5 bg-white border border-gray-200 rounded-2xl shadow-xl z-50 overflow-hidden">
                    <div class="px-3 py-2 bg-gray-50 border-b border-gray-100 flex justify-between gap-1 text-[11px] text-gray-500 font-semibold"><span><i class="fa-solid fa-list-check text-[#39A900] mr-1"></i> Tipos disponibles</span><span x-text="options.length + ' opciones'"></span></div>
                    <template x-for="item in options" :key="item.value">
                        <button type="button" @click="selected = item.value; open = false; $nextTick(() => { applyFilters(); $refs.trigger.focus(); })" :aria-pressed="(selected === item.value).toString()" class="w-full text-left px-3 py-2.5 text-xs flex items-center gap-2 hover:bg-emerald-50 transition" :class="selected === item.value ? 'bg-emerald-50 font-bold text-emerald-800' : 'text-gray-700'">
                            <i class="fa-solid" :class="[item.icon, item.value === 'PDF' ? 'text-red-500' : 'text-[#39A900]']"></i><span class="flex-1" x-text="item.label"></span><i x-show="selected === item.value" class="fa-solid fa-check text-[#39A900]"></i>
                        </button>
                    </template>
                </div>
            </div>

            <div class="relative" x-data="{ open: false, selected: '', options: [{'value': '', 'label': 'Todos', 'icon': 'fa-layer-group'}, {'value': 'EXCEL', 'label': 'Excel (.xlsx)', 'icon': 'fa-file-excel'}, {'value': 'PDF', 'label': 'PDF Institucional', 'icon': 'fa-file-pdf'}] }" @click.away="open = false" @keydown.escape="open = false; $refs.trigger.focus()">
                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1" for="filterFormato-trigger">Formato</label>
                <input type="hidden" id="filterFormato" :value="selected">
                <button id="filterFormato-trigger" x-ref="trigger" type="button" @click="open = !open" :aria-expanded="open.toString()" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium text-gray-700 flex items-center justify-between gap-2 hover:border-emerald-600 focus:border-emerald-600 outline-none transition">
                    <span x-text="options.find(o => o.value === selected).label"></span><i class="fa-solid fa-chevron-down text-[10px] text-gray-400 transition-transform" :class="open ? 'rotate-180 text-emerald-600' : ''"></i>
                </button>
                <div x-show="open" x-transition style="display:none" class="absolute left-0 right-0 mt-1.5 bg-white border border-gray-200 rounded-2xl shadow-xl z-50 overflow-hidden">
                    <div class="px-3 py-2 bg-gray-50 border-b border-gray-100 flex justify-between gap-1 text-[11px] text-gray-500 font-semibold"><span><i class="fa-solid fa-list-check text-[#39A900] mr-1"></i> Formatos disponibles</span><span x-text="options.length + ' opciones'"></span></div>
                    <template x-for="item in options" :key="item.value">
                        <button type="button" @click="selected = item.value; open = false; $nextTick(() => { applyFilters(); $refs.trigger.focus(); })" :aria-pressed="(selected === item.value).toString()" class="w-full text-left px-3 py-2.5 text-xs flex items-center gap-2 hover:bg-emerald-50 transition" :class="selected === item.value ? 'bg-emerald-50 font-bold text-emerald-800' : 'text-gray-700'">
                            <i class="fa-solid" :class="[item.icon, item.value === 'PDF' ? 'text-red-500' : 'text-[#39A900]']"></i><span class="flex-1" x-text="item.label"></span><i x-show="selected === item.value" class="fa-solid fa-check text-[#39A900]"></i>
                        </button>
                    </template>
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Buscar por Nombre</label>
                <div class="relative">
                    <input type="text" id="filterText" onkeyup="applyFilters()" placeholder="Buscar reporte..." 
                           class="w-full pl-8 pr-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl font-medium text-gray-800 focus:bg-white focus:border-emerald-600 outline-none transition">
                    <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2.5 text-gray-400 text-xs"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla Principal de Reportes -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-gray-50 flex items-center justify-between">
            <div>
                <h2 class="font-editorial text-base font-bold text-[#00131E] flex items-center gap-2">
                    <i class="fa-solid fa-table-list text-[#39A900] text-sm"></i>
                    Listado de Reportes Disponibles
                </h2>
                <span class="text-[11px] text-gray-400 mt-0.5 block">Haz clic en una fila para ver su desglose o gestionarla</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs" id="reportesTable" data-record-pagination="report-row">
                <thead class="bg-gray-50/80 text-gray-500 font-bold uppercase tracking-wider text-[10px] border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-4">ID</th>
                        <th class="py-3.5 px-4">Reporte</th>
                        <th class="py-3.5 px-4">Fecha</th>
                        <th class="py-3.5 px-4">Generado por</th>
                        <th class="py-3.5 px-4">Formato</th>
                        <th class="py-3.5 px-4">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse($reportes as $index => $item)
                        @php
                            $jsonData = json_encode($item);
                        @endphp
                        <tr class="report-row hover:bg-emerald-50/40 cursor-pointer transition {{ $index === 0 ? 'bg-emerald-50/60 font-semibold' : '' }}" 
                            id="rep-row-{{ $item['id'] }}"
                            data-id="{{ $item['id'] }}"
                            data-program="{{ $item['program'] ?? '' }}"
                            data-title="{{ $item['title'] ?? '' }}"
                            data-type="{{ $item['type'] ?? '' }}"
                            data-format="{{ $item['format'] ?? '' }}"
                            onclick="selectReporte({{ $jsonData }}, 'rep-row-{{ $item['id'] }}')">
                            
                            <td class="py-3.5 px-4 font-bold text-emerald-800">
                                {{ $item['id'] }}
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-bold text-gray-900">{{ $item['title'] }}</div>
                                <div class="text-[10px] text-gray-400 mt-0.5">
                                    <i class="fa-solid fa-graduation-cap text-[9px] mr-1"></i>{{ $item['program'] ?? 'General' }}
                                </div>
                            </td>

                            <td class="py-3.5 px-4 text-gray-500 font-medium">
                                {{ $item['date'] }}
                            </td>

                            <td class="py-3.5 px-4 font-medium text-gray-600">
                                {{ $item['generated_by'] }}
                            </td>

                            <td class="py-3.5 px-4">
                                @if(($item['format'] ?? '') === 'PDF')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-red-50 text-red-700 border border-red-200">
                                        <i class="fa-solid fa-file-pdf"></i> PDF
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-file-excel"></i> Excel
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    {{ $item['status'] ?? 'GENERADO' }}
                                </span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400">
                                <i class="fa-solid fa-folder-open text-2xl mb-2 text-gray-300"></i>
                                <div>No se han generado reportes institucionales todavía.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
