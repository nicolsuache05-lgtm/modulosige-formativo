<!-- Modules/Egresados/resources/views/superadmin/partials/_modal_perfil_egresado.blade.php -->
<!-- VENTANA FLOTANTE: PERFIL COMPLETO DEL EGRESADO (Estilo idéntico al expediente de Instructores) -->

<div x-show="openModalPerfilEgresado" 
     style="display: none;"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @keydown.window.escape="openModalPerfilEgresado = false"
     class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6" x-cloak>
    
    <div @click.away="openModalPerfilEgresado = false" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-gray-100 flex flex-col max-h-[92vh] overflow-hidden">
        
        <!-- Encabezado de la Ventana Flotante con Identidad SENA ERP -->
        <div class="flex items-center justify-between border-b-2 border-[#39A900] px-6 sm:px-8 py-5 bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002336] text-white">
            <div class="flex items-center gap-4">
                <div id="modalEgresadoInitials" class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#39A900] to-[#2e8b00] text-white flex items-center justify-center font-bold text-lg shadow-md shadow-black/20">
                    EG
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[10.5px] font-extrabold text-[#62E31D] uppercase tracking-wider">EXPEDIENTE DEL EGRESADO · SIGE</span>
                        <span id="modalEgresadoActivePill" class="px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/40 uppercase">
                            ACTIVO
                        </span>
                        <span id="modalEgresadoStatusPill" class="px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-[#39A900]/20 text-[#62E31D] border border-[#39A900]/40 uppercase">
                            CERTIFICADO
                        </span>
                    </div>
                    <h3 id="modalEgresadoName" class="text-xl font-bold text-white tracking-tight">Cargando egresado...</h3>
                    <p class="text-xs text-white/70 mt-0.5">Centro de Formación Agroindustrial La Angostura — CEFA</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button @click="openModalPerfilEgresado = false" type="button" class="text-white/70 hover:text-white p-2 rounded-xl hover:bg-white/10 transition cursor-pointer" title="Cerrar ventana">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- Cuerpo de la Ventana Flotante con Scroll -->
        <div class="px-6 sm:px-8 py-6 overflow-y-auto space-y-6">
            
            <!-- 1. Información de Contacto y Personal -->
            <div>
                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-3 pb-1 border-b border-gray-100 flex items-center gap-1.5">
                    <i class="fa-solid fa-id-card text-[#39A900]"></i>
                    <span>Información Personal y de Contacto</span>
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-gray-50/80 border border-gray-100 p-3.5 rounded-2xl">
                        <span class="text-[10px] text-gray-400 font-bold uppercase block">Documento de Identidad</span>
                        <p id="modalEgresadoDoc" class="text-sm font-bold text-[#00131E] mt-0.5">Cédula: N/A</p>
                    </div>
                    <div class="bg-gray-50/80 border border-gray-100 p-3.5 rounded-2xl">
                        <span class="text-[10px] text-gray-400 font-bold uppercase block">Correo Electrónico</span>
                        <p id="modalEgresadoEmail" class="text-sm font-bold text-[#00131E] mt-0.5 break-all">correo@sena.edu.co</p>
                    </div>
                    <div class="bg-gray-50/80 border border-gray-100 p-3.5 rounded-2xl">
                        <span class="text-[10px] text-gray-400 font-bold uppercase block">Teléfono / Celular</span>
                        <p id="modalEgresadoPhone" class="text-sm font-bold text-[#00131E] mt-0.5">No registra</p>
                    </div>
                    <div class="bg-gray-50/80 border border-gray-100 p-3.5 rounded-2xl">
                        <span class="text-[10px] text-gray-400 font-bold uppercase block">Protección de Datos (Habeas Data)</span>
                        <p class="text-sm font-bold text-[#39A900] mt-0.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-shield-halved text-[#39A900]"></i>
                            <span>Autorizado y Verificado</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- 2. Formación Académica SENA -->
            <div>
                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-3 pb-1 border-b border-gray-100 flex items-center gap-1.5">
                    <i class="fa-solid fa-graduation-cap text-[#39A900]"></i>
                    <span>Formación Académica SENA</span>
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-emerald-50/50 border border-emerald-200/60 p-3.5 rounded-2xl sm:col-span-2">
                        <span class="text-[10px] text-[#39A900] font-bold uppercase block">Programa Principal de Formación</span>
                        <p id="modalEgresadoProgram" class="text-sm font-bold text-[#00131E] mt-0.5">Análisis y Desarrollo de Software (ADSO)</p>
                    </div>
                    <div class="bg-emerald-50/50 border border-emerald-200/60 p-3.5 rounded-2xl">
                        <span class="text-[10px] text-[#39A900] font-bold uppercase block">Código de Ficha</span>
                        <p id="modalEgresadoCode" class="text-sm font-bold text-[#00131E] mt-0.5">N/A</p>
                    </div>
                    <div class="bg-emerald-50/50 border border-emerald-200/60 p-3.5 rounded-2xl">
                        <span class="text-[10px] text-[#39A900] font-bold uppercase block">Centro de Formación</span>
                        <p class="text-sm font-bold text-[#00131E] mt-0.5">CEFA La Angostura (Campoalegre)</p>
                    </div>
                </div>
            </div>

            <!-- 3. Situación Laboral y Ocupacional -->
            <div>
                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-3 pb-1 border-b border-gray-100 flex items-center gap-1.5">
                    <i class="fa-solid fa-briefcase text-[#001A29]"></i>
                    <span>Situación Laboral y Ocupacional</span>
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-[#001A29]/[0.03] border border-[#001A29]/10 p-3.5 rounded-2xl">
                        <span class="text-[10px] text-[#001A29] font-bold uppercase block">Estado Actual</span>
                        <p id="modalEgresadoStatusText" class="text-sm font-bold text-[#00131E] mt-0.5">CERTIFICADO</p>
                    </div>
                    <div class="bg-[#001A29]/[0.03] border border-[#001A29]/10 p-3.5 rounded-2xl">
                        <span class="text-[10px] text-[#001A29] font-bold uppercase block">Empresa Actual / Vinculación</span>
                        <p class="text-sm font-bold text-[#00131E] mt-0.5">Agroindustrias del Huila S.A.S</p>
                    </div>
                </div>
            </div>

            <!-- 4. Trazabilidad de Seguimiento -->
            <div>
                <div class="flex items-center justify-between mb-3 pb-1 border-b border-gray-100">
                    <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-timeline text-[#39A900]"></i>
                        <span>Trazabilidad de Seguimiento Institucional</span>
                    </h4>
                    <span class="text-[10px] text-[#39A900] font-bold">Bitácora Oficial</span>
                </div>
                
                <div id="modalSeguimientosLoading" class="hidden text-xs text-gray-500 py-4">
                    Cargando historial de seguimientos...
                </div>
                <div id="modalSeguimientosEmpty" class="hidden text-xs text-gray-500 bg-gray-50 border border-gray-100 rounded-xl p-4">
                    Este egresado aún no tiene seguimientos registrados.
                </div>
                <div id="modalSeguimientosError" class="hidden text-xs text-red-700 bg-red-50 border border-red-100 rounded-xl p-4">
                    No fue posible cargar el historial de seguimientos.
                </div>
                <div id="modalSeguimientosTimeline" class="hidden relative border-l-2 border-[#39A900]/30 ml-3 space-y-6 pb-2"></div>
            </div>

        </div>

        <!-- Pie de la Ventana Flotante con Botones Institucionales ERP -->
        <div class="border-t border-gray-100 px-6 sm:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-3 bg-[#f8faf9]">
            <button type="button" 
                    @click="openModalPerfilEgresado = false" 
                    class="w-full sm:w-auto px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition cursor-pointer text-center">
                Cerrar Expediente
            </button>

            <div class="flex items-center gap-2.5 w-full sm:w-auto justify-end">
                <button type="button" 
                        @click="openModalPerfilEgresado = false; openEditarModal(); openModalEditar = true;" 
                        class="px-5 py-2.5 bg-gradient-to-r from-[#00131E] to-[#001A29] hover:from-[#001A29] hover:to-[#00283d] text-white text-xs font-bold rounded-xl transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 cursor-pointer border border-white/10 flex items-center gap-1.5">
                    <i class="fa-solid fa-pen-to-square text-[#62E31D]"></i>
                    <span>Editar Datos</span>
                </button>

                <button type="button" 
                        @click="openModalPerfilEgresado = false; openModalSeguimiento = true;" 
                        class="px-5 py-2.5 bg-gradient-to-r from-[#39A900] to-[#2e8b00] hover:from-[#2e8b00] hover:to-[#247000] text-white text-xs font-bold rounded-xl transition-all duration-200 shadow-md shadow-[#39A900]/25 hover:shadow-lg hover:-translate-y-0.5 cursor-pointer flex items-center gap-2 border-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Registrar Seguimiento</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const seguimientoHistoryUrlTemplate = @json(
        (request()->is('*instructor*') || (Auth::check() && Auth::user()->hasRole('instructor')))
            ? route('egresados.instructor.seguimiento.historial', ['id' => '__ID__'])
            : route('egresados.superadmin.seguimiento.historial', ['id' => '__ID__'])
    );

    async function loadSeguimientosEgresado(apprenticeId) {
        const loading = document.getElementById('modalSeguimientosLoading');
        const empty = document.getElementById('modalSeguimientosEmpty');
        const error = document.getElementById('modalSeguimientosError');
        const timeline = document.getElementById('modalSeguimientosTimeline');
        if (!loading || !empty || !error || !timeline) return;

        loading.classList.remove('hidden');
        empty.classList.add('hidden');
        error.classList.add('hidden');
        timeline.classList.add('hidden');
        timeline.replaceChildren();

        try {
            const url = seguimientoHistoryUrlTemplate.replace('__ID__', encodeURIComponent(apprenticeId));
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);

            const result = await response.json();
            if (!Array.isArray(result.data)) throw new Error('Respuesta de historial inválida');

            loading.classList.add('hidden');
            if (!result.data.length) {
                empty.classList.remove('hidden');
                return;
            }

            result.data.forEach(function(item) {
                const entry = document.createElement('div');
                entry.className = 'relative pl-6';

                const marker = document.createElement('div');
                marker.className = 'absolute -left-[9px] top-1 w-4 h-4 bg-white border-2 border-[#39A900] rounded-full';
                entry.appendChild(marker);

                const content = document.createElement('div');
                const date = document.createElement('span');
                date.className = 'text-xs font-bold text-[#39A900]';
                date.textContent = item.fecha || '';
                content.appendChild(date);

                const title = document.createElement('h5');
                title.className = 'font-bold text-[#00131E] mt-0.5 text-sm';
                title.textContent = item.tipo_contacto || 'Seguimiento';
                content.appendChild(title);

                if (item.estado_laboral) {
                    const status = document.createElement('p');
                    status.className = 'text-xs text-gray-600 mt-1';
                    status.textContent = 'Estado laboral: ' + item.estado_laboral;
                    content.appendChild(status);
                }

                if (item.empresa_actual) {
                    const company = document.createElement('p');
                    company.className = 'text-xs text-gray-600 mt-1';
                    company.textContent = 'Empresa / Ocupación: ' + item.empresa_actual;
                    content.appendChild(company);
                }

                const observations = document.createElement('p');
                observations.className = 'text-xs text-gray-600 mt-1 leading-relaxed whitespace-pre-line';
                observations.textContent = item.observaciones || '';
                content.appendChild(observations);

                const registeredBy = document.createElement('span');
                registeredBy.className = 'text-[10px] text-gray-400 mt-1.5 block';
                registeredBy.textContent = 'Registrado por: ' + (item.registrado_por || 'Usuario no disponible') +
                    (item.registrado_el ? ' · ' + item.registrado_el : '');
                content.appendChild(registeredBy);

                entry.appendChild(content);
                timeline.appendChild(entry);
            });

            timeline.classList.remove('hidden');
        } catch (loadError) {
            loading.classList.add('hidden');
            error.classList.remove('hidden');
            console.error('Error al cargar el historial de seguimientos:', loadError);
        }
    }

    /**
     * Rellena todos los campos de la ventana flotante de perfil de egresado
     */
    function populateModalPerfilEgresado(data) {
        if (!data) return;

        // Mantener sincronizado globalmente
        window.currentSelectedEgresado = data;
        if (typeof populateModalEditar === 'function') {
            populateModalEditar(data);
        }

        const mpInit = document.getElementById('modalEgresadoInitials');
        if (mpInit) {
            mpInit.style.overflow = 'hidden';
            if (typeof window.renderSigeAvatar === 'function') {
                window.renderSigeAvatar(mpInit, data.avatar, data.initials || 'EG', data.name || 'Egresado');
            } else {
                mpInit.innerText = data.initials || 'EG';
            }
        }

        const mpName = document.getElementById('modalEgresadoName');
        if (mpName) mpName.innerText = data.name || 'Egresado';

        const mpDoc = document.getElementById('modalEgresadoDoc');
        if (mpDoc) mpDoc.innerText = (data.document_type || 'CC') + ': ' + (data.document || 'N/A');

        const mpEmail = document.getElementById('modalEgresadoEmail');
        if (mpEmail) mpEmail.innerText = data.email || 'Sin correo';

        const mpPhone = document.getElementById('modalEgresadoPhone');
        if (mpPhone) mpPhone.innerText = data.phone || 'No registra';

        const mpProg = document.getElementById('modalEgresadoProgram');
        if (mpProg) mpProg.innerText = data.program || 'Programa de Formación CEFA';

        const mpCode = document.getElementById('modalEgresadoCode');
        if (mpCode) mpCode.innerText = data.code || 'N/A';

        const mpActivePill = document.getElementById('modalEgresadoActivePill');
        if (mpActivePill) {
            if (data.is_active) {
                mpActivePill.innerText = 'ACTIVO';
                mpActivePill.className = 'px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/40 uppercase';
            } else {
                mpActivePill.innerText = 'INACTIVO';
                mpActivePill.className = 'px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-rose-500/20 text-rose-300 border border-rose-400/40 uppercase';
            }
        }

        const statusText = data.status || 'CERTIFICADO';
        const mpStatusPill = document.getElementById('modalEgresadoStatusPill');
        if (mpStatusPill) {
            mpStatusPill.innerText = statusText;
            mpStatusPill.className = 'px-2 py-0.5 text-[10px] font-extrabold rounded-full uppercase ' +
                (data.pill_class === 'status-blue' ? 'bg-blue-500/20 text-blue-300 border border-blue-400/40' :
                (data.pill_class === 'status-red' ? 'bg-red-500/20 text-red-300 border border-red-400/40' :
                (data.pill_class === 'status-amber' ? 'bg-amber-500/20 text-amber-300 border border-amber-400/40' :
                'bg-[#39A900]/20 text-[#62E31D] border border-[#39A900]/40')));
        }

        const mpStatusText = document.getElementById('modalEgresadoStatusText');
        if (mpStatusText) mpStatusText.innerText = statusText;

        // Sincronizar datos en el modal de seguimiento
        const segInput = document.getElementById('seguimiento_egresado_id');
        if (segInput && data.id) segInput.value = data.id;
        const segLabel = document.getElementById('seguimiento_egresado_name_label');
        if (segLabel && data.name) segLabel.innerText = data.name;
    }
</script>
