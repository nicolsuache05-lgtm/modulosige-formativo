@php
    $selectorPrograms = (isset($programs) && count($programs) > 0)
        ? $programs
        : \Modules\Egresados\Http\Controllers\ReportesController::getApprenticePrograms();

    $selectorCourses = (isset($courses) && count($courses) > 0)
        ? $courses
        : \Modules\SICA\Entities\Course::with('program')->whereHas('apprentices')->orderBy('code')->get();

    $coursesPayload = collect($selectorCourses)->map(fn ($c) => [
        'code' => (string) $c->code,
        'program' => $c->program ? trim((string) $c->program->name) : '',
    ])->values();

    $programInputId = $programInputId ?? 'selector_programa';
    $fichaInputId = $fichaInputId ?? 'selector_ficha';
    $fichaLabel = $fichaLabel ?? 'Código de Ficha';
    $programRequired = (bool) ($programRequired ?? false);
    $fichaRequired = (bool) ($fichaRequired ?? false);
    $syncEvent = $syncEvent ?? '';
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4"
     x-data="{
        programExpanded: false,
        programSearch: '',
        selectedProgram: '',
        fichaExpanded: false,
        fichaSearch: '',
        selectedFicha: '',
        allCourses: @js($coursesPayload),
        normalize(v) {
            return String(v || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
        },
        closeProgramList() {
            this.programExpanded = false;
            if (this.selectedProgram) {
                this.programSearch = this.selectedProgram;
            }
        },
        closeFichaList() {
            this.fichaExpanded = false;
            if (this.selectedFicha) {
                this.fichaSearch = this.selectedFicha;
            }
        },
        filteredCourses() {
            const progNorm = this.normalize(this.selectedProgram);
            const q = this.normalize(this.fichaSearch);
            return this.allCourses.filter(c => {
                const matchProg = !progNorm || this.normalize(c.program) === progNorm;
                const matchQuery = !q || this.normalize(c.code).includes(q) || this.normalize(c.program).includes(q);
                return matchProg && matchQuery;
            });
        },
        selectProgram(progName) {
            this.selectedProgram = progName || '';
            this.programSearch = this.selectedProgram;
            this.programExpanded = false;
            if (this.selectedFicha && this.selectedProgram) {
                const progNorm = this.normalize(this.selectedProgram);
                const valid = this.allCourses.some(c => c.code === this.selectedFicha && this.normalize(c.program) === progNorm);
                if (!valid) {
                    this.selectedFicha = '';
                    this.fichaSearch = '';
                }
            }
        },
        selectFicha(course) {
            if (!course) {
                this.selectedFicha = '';
                this.fichaSearch = '';
                this.fichaExpanded = false;
                return;
            }
            this.selectedFicha = course.code;
            this.fichaSearch = course.code;
            this.fichaExpanded = false;
            if (course.program && (!this.selectedProgram || this.normalize(this.selectedProgram) !== this.normalize(course.program))) {
                this.selectedProgram = course.program;
                this.programSearch = course.program;
            }
        },
        syncFromExternal(detail) {
            if (!detail) return;
            this.selectedProgram = String(detail.program || '').trim();
            this.programSearch = this.selectedProgram;
            this.selectedFicha = String(detail.ficha || '').trim();
            this.fichaSearch = this.selectedFicha;
            this.programExpanded = false;
            this.fichaExpanded = false;
        }
     }"
     @if($syncEvent) {{ '@' . $syncEvent }}.window="syncFromExternal($event.detail)" @endif>
    <div>
        <label class="block text-xs font-bold text-gray-700 mb-1">
            Programa de Formación @if($programRequired)<span class="text-red-500">*</span>@endif
        </label>
        <div class="relative" @click.outside="closeProgramList()" @keydown.escape.stop="closeProgramList()">
            <input type="hidden" name="programa" id="{{ $programInputId }}" :value="selectedProgram">
            <div class="flex items-center bg-gray-50 border border-gray-200 rounded-xl focus-within:bg-white focus-within:border-[#39A900] focus-within:ring-2 focus-within:ring-[#39A900]/20 transition">
                <input type="text"
                       x-ref="programSearch"
                       x-model="programSearch"
                       autocomplete="off"
                       @if($programRequired) required @endif
                       placeholder="Buscar programa..."
                       aria-label="Buscar programa de formación"
                       :aria-expanded="programExpanded"
                       @focus="programExpanded=true"
                       @click="programExpanded=true"
                       @input="programExpanded=true; selectedProgram=programSearch.trim();"
                       @keydown.enter.prevent
                       class="min-w-0 flex-1 px-3.5 py-2.5 text-sm bg-transparent outline-none rounded-xl font-medium text-gray-800">
                <button type="button"
                        aria-label="Mostrar programas"
                        @click="if(programExpanded) { closeProgramList(); } else { programExpanded=true; $nextTick(() => $refs.programSearch.focus()); }"
                        class="px-3 py-2 text-[#39A900] cursor-pointer">
                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="programExpanded ? 'rotate-180' : ''"></i>
                </button>
            </div>
            <div x-show="programExpanded" x-cloak style="display:none; z-index:60; min-width:100%;" class="absolute left-0 right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-xl overflow-hidden">
                <div class="p-3 bg-gray-50 border-b border-gray-100 text-xs font-bold text-gray-500 flex items-center justify-between">
                    <span><i class="fa-solid fa-list text-[#39A900] mr-1"></i> Programas del centro</span>
                    <span class="text-[10px] font-semibold text-[#39A900]">{{ count($selectorPrograms) }}</span>
                </div>
                <div class="overflow-y-auto" style="max-height:210px">
                    @foreach($selectorPrograms as $prog)
                        <button type="button"
                                data-program="{{ $prog->name }}"
                                x-show="!programSearch || normalize($el.dataset.program).includes(normalize(programSearch))"
                                @click="selectProgram($el.dataset.program)"
                                :class="normalize(selectedProgram) === normalize($el.dataset.program) ? 'bg-green-50 text-green-800 font-bold' : 'text-gray-700'"
                                class="w-full flex items-center gap-2 text-left px-3 py-2.5 text-sm border-t border-gray-50 hover:bg-green-50 cursor-pointer transition">
                            <i class="fa-solid fa-graduation-cap text-[#39A900] text-xs flex-shrink-0"></i>
                            <span class="flex-1 break-words min-w-0">{{ $prog->name }}</span>
                            <i x-show="normalize(selectedProgram) === normalize($el.dataset.program)" class="fa-solid fa-check text-[#39A900] text-xs"></i>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 mb-1">
            {{ $fichaLabel }} @if($fichaRequired)<span class="text-red-500">*</span>@endif
        </label>
        <div class="relative" @click.outside="closeFichaList()" @keydown.escape.stop="closeFichaList()">
            <input type="hidden" name="ficha" id="{{ $fichaInputId }}" :value="selectedFicha">
            <div class="flex items-center bg-gray-50 border border-gray-200 rounded-xl focus-within:bg-white focus-within:border-[#39A900] focus-within:ring-2 focus-within:ring-[#39A900]/20 transition">
                <input type="text"
                       x-ref="fichaSearch"
                       x-model="fichaSearch"
                       autocomplete="off"
                       @if($fichaRequired) required @endif
                       inputmode="numeric"
                       placeholder="Buscar ficha..."
                       aria-label="Buscar código de ficha"
                       :aria-expanded="fichaExpanded"
                       @focus="fichaExpanded=true"
                       @click="fichaExpanded=true"
                       @input="fichaSearch = fichaSearch.replace(/[^0-9]/g, ''); fichaExpanded=true; selectedFicha=fichaSearch.trim();"
                       @keydown.enter.prevent
                       class="min-w-0 flex-1 px-3.5 py-2.5 text-sm bg-transparent outline-none rounded-xl font-medium text-gray-800">
                <button type="button"
                        aria-label="Mostrar fichas"
                        @click="if(fichaExpanded) { closeFichaList(); } else { fichaExpanded=true; $nextTick(() => $refs.fichaSearch.focus()); }"
                        class="px-3 py-2 text-[#39A900] cursor-pointer">
                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="fichaExpanded ? 'rotate-180' : ''"></i>
                </button>
            </div>
            <div x-show="fichaExpanded" x-cloak style="display:none; z-index:60; min-width:100%;" class="absolute left-0 right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-xl overflow-hidden">
                <div class="p-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between text-xs font-bold text-gray-500">
                    <span><i class="fa-solid fa-hashtag text-[#39A900] mr-1"></i> Fichas disponibles</span>
                    <span class="text-[10px] font-semibold text-[#39A900]" x-text="filteredCourses().length + ' fichas'"></span>
                </div>
                <div class="overflow-y-auto" style="max-height:210px">
                    <template x-for="course in filteredCourses()" :key="course.code">
                        <button type="button"
                                @click="selectFicha(course)"
                                :class="selectedFicha === course.code ? 'bg-green-50 text-green-800 font-bold' : 'text-gray-700'"
                                class="w-full flex items-center gap-2 text-left px-3 py-2.5 text-sm border-t border-gray-50 hover:bg-green-50 cursor-pointer transition">
                            <i class="fa-solid fa-hashtag text-[#39A900] text-xs flex-shrink-0"></i>
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-gray-800" x-text="course.code"></div>
                                <div class="text-[11px] text-gray-500 truncate" x-text="course.program"></div>
                            </div>
                            <i x-show="selectedFicha === course.code" class="fa-solid fa-check text-[#39A900] text-xs"></i>
                        </button>
                    </template>
                    <div x-show="filteredCourses().length === 0" class="p-3 text-center text-xs text-gray-400">
                        No hay fichas registradas para este programa o búsqueda.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
