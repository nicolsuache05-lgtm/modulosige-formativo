@php
    $encCollection = collect($encuestas ?? []);
    $cntCreadas = (int) ($totalCreadas ?? $encCollection->count());
    $cntCerradas = (int) ($totalCerradas ?? $encCollection->filter(fn($e) => strtoupper($e['status'] ?? '') === 'CERRADA')->count());
    $cntActivas = max(0, $cntCreadas - $cntCerradas);
    $cntRespondidas = (int) ($totalRespondidas ?? $encCollection->sum(fn($e) => (int) ($e['respondidas'] ?? 0)));
    $cntPendientes = (int) ($totalPendientes ?? $encCollection->sum(fn($e) => (int) ($e['pendientes'] ?? 0)));

    $publicoGroups = $encCollection
        ->groupBy(fn($e) => trim((string) ($e['target'] ?? 'Todos los Egresados')) ?: 'Todos los Egresados')
        ->map(fn($grp) => $grp->count())
        ->sortDesc();

    $topPublicos = $publicoGroups->take(4);
    $otrosPublicos = $publicoGroups->slice(4)->sum();
    if ($otrosPublicos > 0) {
        $topPublicos = $topPublicos->put('Otros públicos', $otrosPublicos);
    }
    if ($topPublicos->count() <= 1 && $cntCreadas > 0) {
        $topPublicos = collect([
            'Encuestas Activas' => $cntActivas,
            'Encuestas Cerradas' => $cntCerradas,
        ])->filter(fn($v) => $v > 0);
    }

    $encDonutLabels = $topPublicos->keys()->values()->all();
    $encDonutValues = $topPublicos->values()->all();
@endphp

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Gráfica 1: Estadísticas Generales de Encuestas (Highcharts 3D) -->
    <div style="padding:0; overflow:hidden; border-radius:18px; border:1px solid #e2e8f0; box-shadow:0 8px 24px rgba(0,19,30,0.06); background:#ffffff; display:flex; flex-direction:column;">
        <div style="background:linear-gradient(135deg, #00131E 0%, #002336 62%, #14532D 100%); padding:14px 18px; display:flex; align-items:center; justify-content:space-between; gap:12px; border-bottom:3px solid #39A900;">
            <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:38px; height:38px; border-radius:10px; background:rgba(57,169,0,0.2); border:1px solid rgba(98,227,29,0.45); display:flex; align-items:center; justify-content:center; color:#62E31D; font-size:16px; flex-shrink:0;">
                    <i class="fa-solid fa-chart-column"></i>
                </div>
                <div>
                    <h3 style="margin:0; font-size:15.5px; font-weight:800; color:#ffffff; line-height:1.2;">Estadísticas de Encuestas</h3>
                    <p style="margin:2px 0 0 0; font-size:11px; color:rgba(255,255,255,0.78); font-weight:500;">Resumen general de instrumentos y participación</p>
                </div>
            </div>
            <span style="background:#ffffff; color:#00131E; font-size:11px; font-weight:700; padding:5px 12px; border-radius:999px; display:inline-flex; align-items:center; gap:6px; box-shadow:0 2px 8px rgba(0,0,0,0.15); white-space:nowrap;">
                <i class="fa-solid fa-chart-simple" style="color:#39A900;"></i> {{ $tasaRespuestaGeneral ?? '0%' }} tasa
            </span>
        </div>

        <div style="padding:14px 16px 12px 16px; flex:1; display:flex; flex-direction:column; justify-content:space-between;">
            <div id="sigeEncuestasIndexBarChart" style="width:100%; height:205px;"></div>
            <div style="display:grid; grid-template-columns:repeat(5, 1fr); gap:6px; margin-top:4px; padding-top:8px; border-top:1px solid #f1f5f9;">
                <div style="display:flex; flex-direction:column; align-items:center; gap:4px;">
                    <span style="width:28px; height:28px; border-radius:999px; background:#39A900; color:#fff; display:flex; align-items:center; justify-content:center; font-size:12px; box-shadow:0 3px 8px rgba(57,169,0,0.3);"><i class="fa-solid fa-clipboard-list"></i></span>
                    <span style="font-size:10.5px; font-weight:700; color:#00131E;">Creadas</span>
                </div>
                <div style="display:flex; flex-direction:column; align-items:center; gap:4px;">
                    <span style="width:28px; height:28px; border-radius:999px; background:#002336; color:#fff; display:flex; align-items:center; justify-content:center; font-size:12px; box-shadow:0 3px 8px rgba(0,35,54,0.28);"><i class="fa-solid fa-bolt"></i></span>
                    <span style="font-size:10.5px; font-weight:700; color:#00131E;">Activas</span>
                </div>
                <div style="display:flex; flex-direction:column; align-items:center; gap:4px;">
                    <span style="width:28px; height:28px; border-radius:999px; background:#15803D; color:#fff; display:flex; align-items:center; justify-content:center; font-size:12px; box-shadow:0 3px 8px rgba(21,128,61,0.28);"><i class="fa-solid fa-lock"></i></span>
                    <span style="font-size:10.5px; font-weight:700; color:#00131E;">Cerradas</span>
                </div>
                <div style="display:flex; flex-direction:column; align-items:center; gap:4px;">
                    <span style="width:28px; height:28px; border-radius:999px; background:#00324D; color:#fff; display:flex; align-items:center; justify-content:center; font-size:12px; box-shadow:0 3px 8px rgba(0,50,77,0.28);"><i class="fa-solid fa-circle-check"></i></span>
                    <span style="font-size:10.5px; font-weight:700; color:#00131E;">Respondidas</span>
                </div>
                <div style="display:flex; flex-direction:column; align-items:center; gap:4px;">
                    <span style="width:28px; height:28px; border-radius:999px; background:#2d8500; color:#fff; display:flex; align-items:center; justify-content:center; font-size:12px; box-shadow:0 3px 8px rgba(45,133,0,0.28);"><i class="fa-solid fa-clock"></i></span>
                    <span style="font-size:10.5px; font-weight:700; color:#00131E;">Pendientes</span>
                </div>
            </div>
        </div>
        <div style="height:4px; background:linear-gradient(90deg, #00131E 0%, #39A900 50%, #62E31D 100%);"></div>
    </div>

    <!-- Gráfica 2: Distribución de Encuestas por Público (Highcharts Donut + Leyenda Card) -->
    <div style="padding:0; overflow:hidden; border-radius:18px; border:1px solid #e2e8f0; box-shadow:0 8px 24px rgba(0,19,30,0.06); background:#ffffff; display:flex; flex-direction:column;">
        <div style="background:linear-gradient(135deg, #00131E 0%, #002336 62%, #14532D 100%); padding:14px 18px; display:flex; align-items:center; justify-content:space-between; gap:12px; border-bottom:3px solid #39A900;">
            <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:38px; height:38px; border-radius:10px; background:rgba(57,169,0,0.2); border:1px solid rgba(98,227,29,0.45); display:flex; align-items:center; justify-content:center; color:#62E31D; font-size:16px; flex-shrink:0;">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
                <div>
                    <h3 style="margin:0; font-size:15.5px; font-weight:800; color:#ffffff; line-height:1.2;">Encuestas por Público</h3>
                    <p style="margin:2px 0 0 0; font-size:11px; color:rgba(255,255,255,0.78); font-weight:500;">Distribución según población objetivo</p>
                </div>
            </div>
            <span style="background:#ffffff; color:#00131E; font-size:11px; font-weight:700; padding:5px 12px; border-radius:999px; display:inline-flex; align-items:center; gap:6px; box-shadow:0 2px 8px rgba(0,0,0,0.15); white-space:nowrap;">
                <i class="fa-solid fa-users" style="color:#39A900;"></i> {{ $cntCreadas }} total
            </span>
        </div>

        <div style="padding:14px 16px; flex:1; display:grid; grid-template-columns:1fr 1.05fr; align-items:center; gap:12px;">
            <div style="position:relative; width:100%; height:235px; display:flex; align-items:center; justify-content:center;">
                <div id="sigeEncuestasIndexDonutChart" style="width:100%; height:235px;"></div>
                <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); width:58px; height:58px; border-radius:999px; background:#ffffff; box-shadow:0 4px 14px rgba(0,19,30,0.12); border:2px solid #f1f5f9; display:flex; align-items:center; justify-content:center; pointer-events:none;">
                    <i class="fa-solid fa-clipboard-question" style="font-size:21px; color:#39A900;"></i>
                </div>
            </div>
            <div id="sigeEncuestasIndexLegend" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:10px 12px; display:flex; flex-direction:column; gap:8px; max-height:220px; overflow-y:auto;"></div>
        </div>
        <div style="height:4px; background:linear-gradient(90deg, #00131E 0%, #39A900 50%, #62E31D 100%);"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Highcharts === 'undefined') return;

    const erpPalette = ['#39A900', '#002336', '#15803D', '#00324D', '#2d8500'];
    const barEl = document.getElementById('sigeEncuestasIndexBarChart');
    if (barEl) {
        Highcharts.chart(barEl, {
            chart: {
                type: 'column',
                backgroundColor: 'transparent',
                height: 205,
                margin: [30, 10, 12, 36],
                style: { fontFamily: 'Poppins, Nunito, sans-serif' },
                options3d: {
                    enabled: true,
                    alpha: 8,
                    beta: 12,
                    depth: 38,
                    viewDistance: 25
                }
            },
            title: { text: null },
            credits: { enabled: false },
            legend: { enabled: false },
            xAxis: {
                categories: ['Creadas', 'Activas', 'Cerradas', 'Respondidas', 'Pendientes'],
                labels: { enabled: false },
                lineColor: '#e2e8f0',
                tickLength: 0,
                gridLineColor: 'transparent'
            },
            yAxis: {
                allowDecimals: false,
                title: { text: null },
                labels: {
                    style: { color: '#64748b', fontSize: '10px', fontWeight: '600' }
                },
                gridLineColor: 'rgba(0, 19, 30, 0.06)'
            },
            tooltip: {
                outside: true,
                useHTML: true,
                backgroundColor: '#00131E',
                borderColor: '#39A900',
                borderWidth: 1.5,
                borderRadius: 14,
                padding: 10,
                shadow: { color: 'rgba(0, 19, 30, 0.28)', offsetX: 0, offsetY: 6, width: 14 },
                style: { color: '#ffffff', fontSize: '11.5px', fontFamily: 'Poppins, Nunito, sans-serif' },
                headerFormat: '<div style="color:#62E31D; font-weight:800; font-size:11px; margin-bottom:2px;">{point.key}</div>',
                pointFormat: '<div style="color:#ffffff; font-weight:600;">Total: <b style="color:#ffffff; font-size:12.5px;">{point.y}</b></div>'
            },
            plotOptions: {
                column: {
                    depth: 28,
                    colorByPoint: true,
                    colors: erpPalette,
                    borderWidth: 0,
                    borderRadius: 6,
                    dataLabels: {
                        enabled: true,
                        y: -10,
                        backgroundColor: '#00131E',
                        borderColor: '#39A900',
                        borderWidth: 1,
                        borderRadius: 999,
                        padding: 4,
                        style: {
                            fontSize: '10px',
                            fontWeight: '800',
                            color: '#ffffff',
                            textOutline: 'none'
                        }
                    }
                }
            },
            series: [{
                name: 'Encuestas',
                data: [
                    {{ $cntCreadas }},
                    {{ $cntActivas }},
                    {{ $cntCerradas }},
                    {{ $cntRespondidas }},
                    {{ $cntPendientes }}
                ]
            }]
        });
    }

    const donutEl = document.getElementById('sigeEncuestasIndexDonutChart');
    if (donutEl) {
        const donutLabels = @json($encDonutLabels);
        const donutValues = @json($encDonutValues);
        const donutColors = ['#62E31D', '#002336', '#39A900', '#14532D', '#00324D'];
        const pieData = donutLabels.map((lbl, idx) => ({
            name: lbl,
            y: donutValues[idx] || 0,
            color: donutColors[idx % donutColors.length]
        }));

        const legendContainer = document.getElementById('sigeEncuestasIndexLegend');
        if (legendContainer) {
            legendContainer.innerHTML = '';
            if (!pieData.length) {
                const empty = document.createElement('div');
                empty.style.cssText = 'font-size:11px; color:#64748b; text-align:center; padding:12px;';
                empty.textContent = 'Sin datos de encuestas';
                legendContainer.appendChild(empty);
            } else {
                pieData.forEach(item => {
                    const row = document.createElement('div');
                    row.style.cssText = 'display:flex; align-items:center; justify-content:space-between; gap:8px; padding:4px 2px;';

                    const left = document.createElement('div');
                    left.style.cssText = 'display:flex; align-items:center; gap:8px; min-width:0;';

                    const dot = document.createElement('span');
                    dot.style.cssText = `width:10px; height:10px; border-radius:999px; background:${item.color}; flex-shrink:0;`;

                    const label = document.createElement('span');
                    label.style.cssText = 'font-size:10.5px; font-weight:700; color:#00131E; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;';
                    label.title = String(item.name);
                    label.textContent = String(item.name);

                    const pill = document.createElement('span');
                    pill.style.cssText = 'background:#e2e8f0; color:#00131E; font-size:10.5px; font-weight:800; padding:2px 8px; border-radius:999px; flex-shrink:0;';
                    pill.textContent = String(item.y);

                    left.append(dot, label);
                    row.append(left, pill);
                    legendContainer.appendChild(row);
                });
            }
        }

        Highcharts.chart(donutEl, {
            chart: {
                type: 'pie',
                backgroundColor: 'transparent',
                height: 235,
                spacing: [4, 4, 4, 4],
                style: { fontFamily: 'Poppins, Nunito, sans-serif' }
            },
            title: { text: null },
            credits: { enabled: false },
            tooltip: {
                outside: true,
                useHTML: true,
                backgroundColor: '#00131E',
                borderColor: '#39A900',
                borderWidth: 1.5,
                borderRadius: 14,
                padding: 10,
                shadow: { color: 'rgba(0, 19, 30, 0.28)', offsetX: 0, offsetY: 6, width: 14 },
                style: { color: '#ffffff', fontSize: '11.5px', fontFamily: 'Poppins, Nunito, sans-serif' },
                headerFormat: '<div style="color:#62E31D; font-weight:800; font-size:10.5px; margin-bottom:2px; max-width:210px; white-space:normal;">{point.key}</div>',
                pointFormat: '<div style="color:#ffffff; font-weight:600;"><b style="font-size:12.5px;">{point.y}</b> encuesta(s) <span style="color:#85df45; font-weight:700;">({point.percentage:.0f}%)</span></div>'
            },
            legend: { enabled: false },
            plotOptions: {
                pie: {
                    center: ['50%', '50%'],
                    size: '92%',
                    innerSize: '54%',
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    showInLegend: false,
                    dataLabels: {
                        enabled: true,
                        distance: -20,
                        format: '{point.y}',
                        style: {
                            fontSize: '11px',
                            fontWeight: '800',
                            color: '#ffffff',
                            textOutline: '1px rgba(0, 19, 30, 0.55)'
                        }
                    }
                }
            },
            series: [{
                name: 'Encuestas',
                data: pieData
            }]
        });
    }
});
</script>
