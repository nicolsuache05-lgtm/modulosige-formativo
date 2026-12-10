<!-- ============================================== -->
<!-- 4. MODAL PARA CREAR / CONFIGURAR REPORTE (SENA ERP) -->
<!-- ============================================== -->
<div x-show="openModal" 
     style="display: none;"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @keydown.window.escape="openModal = false"
     class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-sm flex items-start justify-center pt-8 sm:pt-12 p-3 sm:p-4" x-cloak>
    
    <div @click.away="openModal = false" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 -translate-y-4 scale-95"
         class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-gray-100 flex flex-col max-h-[92vh] overflow-hidden transform">
        
        <!-- Encabezado del Modal con Identidad SENA ERP -->
        <div class="flex items-center justify-between border-b-2 border-[#39A900] px-6 sm:px-8 py-5 bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002336] text-white">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#39A900] to-[#2e8b00] text-white flex items-center justify-center text-lg shadow-md shadow-black/20 flex-shrink-0">
                    <i class="fa-solid fa-file-circle-plus"></i>
                </div>
                <div>
                    <div class="text-[9.5px] font-extrabold text-[#62E31D] uppercase tracking-wider">GENERADOR DE REPORTES · SIGE ERP</div>
                    <h3 class="text-base sm:text-lg font-bold text-white tracking-tight">Configurar Nuevo Reporte</h3>
                    <p class="text-xs text-white/75 mt-0.5">Defina los parámetros, filtros y formato institucional de exportación.</p>
                </div>
            </div>
            <button @click="openModal = false" type="button" class="text-white/70 hover:text-white p-2 rounded-xl hover:bg-white/10 transition cursor-pointer" title="Cerrar ventana">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Cuerpo del Formulario con Scroll Suave -->
        <div class="px-6 sm:px-8 py-5 overflow-y-auto space-y-6 bg-[#f8fafc]/80">
            <form autocomplete="off" id="form-crear-reporte" action="{{ route('egresados.superadmin.reportes.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Sección 1: Información Base -->
                <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-xs border-l-4 border-l-[#39A900] space-y-4">
                    <div class="flex items-center justify-between pb-2 border-b border-gray-100">
                        <h4 class="text-[11px] font-bold text-[#00131E] uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-circle-info text-[#39A900]"></i>
                            Configuración Base del Documento
                        </h4>
                        <span class="text-[10.5px] text-gray-400 font-medium">* Campos obligatorios</span>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[11px] font-bold text-[#00131E] uppercase tracking-wide mb-1.5 flex items-center gap-1.5">
                                <i class="fa-solid fa-file-signature text-[#39A900]"></i>
                                <span>Nombre del Reporte</span>
                                <span class="text-red-500">*</span>
                            </label>
                            <input autocomplete="off" type="text" name="nombre_reporte" required 
                                   class="w-full px-4 py-2.5 text-sm bg-gray-50/60 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none transition font-semibold text-gray-800" 
                                   placeholder="Ej. Consolidado Empleabilidad ADSO 2026">
                        </div>
            <div class="relative" x-data="{ open: false, selected: @js(old('categoria_reporte', '')), options: [{'value': 'EMPLEABILIDAD', 'label': 'Empleabilidad', 'icon': 'fa-briefcase'}, {'value': 'SEGUIMIENTO', 'label': 'Seguimiento', 'icon': 'fa-list-check'}, {'value': 'ENCUESTAS', 'label': 'Encuestas', 'icon': 'fa-square-poll-vertical'}, {'value': 'DIRECTORIO', 'label': 'Directorio', 'icon': 'fa-address-book'}] }" @click.away="open = false" @keydown.escape="open = false; $refs.trigger.focus()">
                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1" for="categoria-reporte">Tipo de Reporte <span class="text-red-500">*</span></label>
                <input type="hidden" name="categoria_reporte" :value="selected">
                <button id="categoria-reporte" x-ref="trigger" type="button" @click="open = !open" :aria-expanded="open.toString()" class="w-full px-4 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl font-medium text-gray-700 flex items-center justify-between gap-2 hover:border-emerald-600 focus:border-emerald-600 outline-none transition">
                    <span x-text="(options.find(o => o.value === selected) || {}).label || 'Selecciona el tipo de reporte'"></span><i class="fa-solid fa-chevron-down text-[10px] text-gray-400 transition-transform" :class="open ? 'rotate-180 text-emerald-600' : ''"></i>
                </button>
                <div x-show="open" x-transition style="display:none" class="absolute left-0 right-0 mt-1.5 bg-white border border-gray-200 rounded-2xl shadow-xl z-50 overflow-hidden">
                    <div class="px-3 py-2 bg-gray-50 border-b border-gray-100 flex justify-between gap-1 text-[11px] text-gray-500 font-semibold"><span><i class="fa-solid fa-list-check text-[#39A900] mr-1"></i> Tipos disponibles</span><span x-text="options.length + ' opciones'"></span></div>
                    <template x-for="item in options" :key="item.value">
                        <button type="button" @click="selected = item.value; open = false; $nextTick(() => { $refs.trigger.focus(); })" :aria-pressed="(selected === item.value).toString()" class="w-full text-left px-3 py-2.5 text-xs flex items-center gap-2 hover:bg-emerald-50 transition" :class="selected === item.value ? 'bg-emerald-50 font-bold text-emerald-800' : 'text-gray-700'">
                            <i class="fa-solid" :class="[item.icon, item.value === 'PDF' ? 'text-red-500' : 'text-[#39A900]']"></i><span class="flex-1" x-text="item.label"></span><i x-show="selected === item.value" class="fa-solid fa-check text-[#39A900]"></i>
                        </button>
                    </template>
                </div>
            @error('categoria_reporte')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#00131E] uppercase tracking-wide mb-1.5 flex items-center gap-1.5">
                                <i class="fa-solid fa-align-left text-[#39A900]"></i>
                                <span>Descripción del reporte</span>
                                <span class="text-red-500">*</span>
                            </label>
                            <textarea autocomplete="off" name="tipo_reporte" rows="4" required
                                      class="w-full min-h-28 px-4 py-3 text-sm bg-gray-50/60 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none font-medium text-gray-800 transition resize-y"
                                      placeholder="Describe el contenido y propósito del reporte..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Sección 2: Filtros Aplicables -->
                <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-xs border-l-4 border-l-[#001A29] space-y-4">
                    <div class="flex items-center justify-between pb-2 border-b border-gray-100">
                        <h4 class="text-[11px] font-bold text-[#00131E] uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-filter text-[#39A900]"></i>
                            Criterios y Filtros de Búsqueda
                        </h4>
                        <span class="text-[10.5px] text-gray-400 font-medium">Opcional</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold text-[#00131E] uppercase tracking-wide mb-1.5">Programa de Formación</label>
                            <div class="relative" x-data="{ expanded: false, search: '', selected: 'TODOS', closeList() { this.expanded=false; this.search=this.selected==='TODOS' ? '' : this.selected; }, normalize(v) { return v.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase(); } }" @click.outside="closeList()" @keydown.escape.stop="closeList()">
                                <input type="hidden" name="filtro_programa" :value="selected">
                                <div class="flex items-center bg-gray-50 border border-gray-200 rounded-xl focus-within:border-[#39A900] focus-within:ring-2 focus-within:ring-[#39A900]/20">
                                    <input type="text" x-ref="programSearch" x-model="search" autocomplete="off" placeholder="Buscar programa..." aria-label="Buscar programa de formación" :aria-expanded="expanded" @focus="expanded=true" @click="expanded=true" @input="expanded=true; selected='TODOS'" @keydown.enter.prevent class="min-w-0 flex-1 px-3.5 py-2.5 text-sm bg-transparent outline-none rounded-xl">
                                    <button type="button" aria-label="Mostrar programas" @click="if(expanded) { closeList(); } else { expanded=true; $nextTick(() => $refs.programSearch.focus()); }" class="px-3 py-2 text-[#39A900]"><i class="fa-solid fa-chevron-down" :class="expanded ? 'rotate-180' : ''"></i></button>
                                </div>
                                <div x-show="expanded" x-cloak style="display:none; z-index:60; min-width:100%;" class="absolute left-0 right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-xl overflow-hidden">
                                    <div class="p-3 bg-gray-50 border-b border-gray-100 text-xs font-bold text-gray-500"><i class="fa-solid fa-list text-[#39A900]"></i> Programas disponibles</div>
                                    <div class="overflow-y-auto" style="max-height:220px">
                                        @foreach(($programs ?? []) as $prog)
                                            <button type="button" data-program="{{ $prog->name }}" x-show="!search || normalize($el.dataset.program).includes(normalize(search))" @click="selected=$el.dataset.program; search=selected; expanded=false" :class="selected === $el.dataset.program ? 'bg-green-50 text-green-800 font-bold' : ''" class="w-full flex items-center gap-2 text-left px-3 py-3 text-sm border-t border-gray-50 hover:bg-green-50"><i class="fa-solid fa-graduation-cap text-[#39A900]"></i><span class="flex-1 break-words min-w-0">{{ $prog->name }}</span><i x-show="selected === $el.dataset.program" class="fa-solid fa-check text-[#39A900]"></i></button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#00131E] uppercase tracking-wide mb-1.5">Número de Ficha</label>
                            <input autocomplete="off" type="text" name="filtro_ficha" 
                                   class="w-full px-3.5 py-2.5 text-sm bg-gray-50/60 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none font-medium text-gray-800 transition" 
                                   placeholder="Opcional. Ej. 2694551">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-[minmax(0,1.35fr)_minmax(220px,0.65fr)] gap-4 pt-1">
                        <div class="min-w-0">
                            <label class="block text-[11px] font-bold text-[#00131E] uppercase tracking-wide mb-1.5">Rango de Fechas (Desde - Hasta)</label>
                            <div class="flex items-center gap-2">
                                <input autocomplete="off" type="date" id="fecha_inicio_reporte_superadmin" name="fecha_inicio" min="{{ date('Y-m-d') }}" onclick="this.showPicker?.()" title="Seleccionar fecha desde"
                                       onchange="const inicio=this.value; const fin=document.getElementById('fecha_fin_reporte_superadmin'); fin.min=inicio || '{{ date('Y-m-d') }}'; if(fin.value && fin.value < fin.min) fin.value='';"
                                       class="min-w-0 w-full px-2.5 py-2 text-xs bg-white border border-gray-200 rounded-xl cursor-pointer focus:bg-white focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none transition font-medium">
                                <span class="text-xs text-gray-400 font-bold">-</span>
                                <input autocomplete="off" type="date" id="fecha_fin_reporte_superadmin" name="fecha_fin" min="{{ date('Y-m-d') }}" onclick="this.showPicker?.()" title="Seleccionar fecha hasta"
                                       class="min-w-0 w-full px-2.5 py-2 text-xs bg-white border border-gray-200 rounded-xl cursor-pointer focus:bg-white focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none transition font-medium">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#00131E] uppercase tracking-wide mb-1.5">
                                <span>Formato Recomendado</span>
                                <span class="text-red-500">*</span>
                            </label>
                            <select name="formato_exportacion" required class="w-full px-3.5 py-2.5 text-sm bg-gray-50/60 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] outline-none font-semibold text-gray-800 transition">
                                <option value="EXCEL">📊 Hoja de Cálculo (Excel)</option>
                                <option value="PDF">📄 Documento PDF Oficial (Resumen y Tablas)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Sección 3: Datos a incluir -->
                <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-xs space-y-3">
                    <h4 class="text-[11px] font-bold text-[#00131E] uppercase tracking-wider pb-2 border-b border-gray-100 flex items-center gap-2">
                        <i class="fa-solid fa-table-columns text-[#39A900]"></i>
                        Columnas y Dimensiones a Exportar
                    </h4>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-gray-50/70 hover:bg-[#EAF7EE] border border-gray-200/70 cursor-pointer transition">
                            <input type="checkbox" name="columnas[]" value="datos_personales" checked class="rounded border-gray-300 text-[#39A900] focus:ring-[#39A900] w-4 h-4 accent-[#39A900]">
                            <span class="text-xs font-semibold text-gray-700">Datos Personales</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-gray-50/70 hover:bg-[#EAF7EE] border border-gray-200/70 cursor-pointer transition">
                            <input type="checkbox" name="columnas[]" value="contacto" checked class="rounded border-gray-300 text-[#39A900] focus:ring-[#39A900] w-4 h-4 accent-[#39A900]">
                            <span class="text-xs font-semibold text-gray-700">Correo y Teléfono</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-gray-50/70 hover:bg-[#EAF7EE] border border-gray-200/70 cursor-pointer transition">
                            <input type="checkbox" name="columnas[]" value="academico" checked class="rounded border-gray-300 text-[#39A900] focus:ring-[#39A900] w-4 h-4 accent-[#39A900]">
                            <span class="text-xs font-semibold text-gray-700">Info. Académica</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-gray-50/70 hover:bg-[#EAF7EE] border border-gray-200/70 cursor-pointer transition">
                            <input type="checkbox" name="columnas[]" value="laboral" checked class="rounded border-gray-300 text-[#39A900] focus:ring-[#39A900] w-4 h-4 accent-[#39A900]">
                            <span class="text-xs font-semibold text-gray-700">Estado Laboral</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-gray-50/70 hover:bg-[#EAF7EE] border border-gray-200/70 cursor-pointer transition">
                            <input type="checkbox" name="columnas[]" value="seguimientos" class="rounded border-gray-300 text-[#39A900] focus:ring-[#39A900] w-4 h-4 accent-[#39A900]">
                            <span class="text-xs font-semibold text-gray-700">Trazabilidad</span>
                        </label>
                    </div>
                </div>
            </form>
        </div>

        <!-- Pie del Modal con Botones Institucionales ERP -->
        <div class="border-t border-gray-100 px-6 sm:px-8 py-4 flex items-center justify-end gap-3 bg-gray-50/80 rounded-b-3xl">
            <button type="button" @click="openModal = false" 
                    class="px-5 py-2.5 bg-white border border-gray-200 hover:bg-gray-100 text-gray-700 text-xs font-bold rounded-xl transition cursor-pointer shadow-xs">
                Cancelar
            </button>
            <button type="submit" form="form-crear-reporte" 
                    class="px-6 py-2.5 bg-gradient-to-r from-[#001A29] to-[#39A900] hover:from-[#00131E] hover:to-[#2e8b00] text-white text-xs font-bold rounded-xl shadow-md shadow-emerald-950/20 transition cursor-pointer flex items-center gap-2 transform hover:-translate-y-0.5">
                <i class="fa-solid fa-file-export text-xs"></i>
                <span>Generar Reporte</span>
            </button>
        </div>
    </div>
</div>
