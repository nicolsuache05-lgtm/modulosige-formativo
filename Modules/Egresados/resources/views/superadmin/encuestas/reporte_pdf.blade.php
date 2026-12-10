<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#001a29}header{background:#001a29;color:white;padding:20px;border-bottom:4px solid #39a900}h1{font-size:19px}h2{font-size:14px;color:#001a29}table{width:100%;border-collapse:collapse;margin:12px 0}td,th{padding:9px;border-bottom:1px solid #e2e8f0;text-align:left}th{background:#eaf7ee}.bar{height:15px;background:#39a900}.track{background:#edf1f3;width:100%;height:15px}.section{page-break-inside:avoid}small{color:#526673}.kpis td{background:#eaf7ee;border:4px solid white;width:25%;vertical-align:top}.metric{font-size:23px;font-weight:bold;color:#001a29;margin-top:5px}.charts td{border:1px solid #e2e8f0;padding:12px}.charts h2{font-size:12px;margin:0 0 14px}.charts{table-layout:fixed} @page{margin:32px}</style></head><body>
@php
$conv = max(0,(int)($encuesta['enviadas'] ?? 0));
$resp = max(0,(int)($encuesta['respondidas'] ?? $participantes));
$pend = max(0,(int)($encuesta['pendientes'] ?? ($conv-$resp)));
$rate = $conv ? round(100*$resp/$conv,1) : 0;
$max = max(1,$conv,$resp,$pend);
$portion = ($resp+$pend) ? $resp/($resp+$pend) : 0;
$arc = 2*pi()*57;
$ring = '<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160" viewBox="0 0 160 160"><circle cx="80" cy="80" r="57" fill="none" stroke="'.(($resp+$pend) ? '#001A29' : '#E2E8F0').'" stroke-width="23"/>';
if ($portion > 0) { $ring .= '<circle cx="80" cy="80" r="57" fill="none" stroke="#39A900" stroke-width="23" stroke-dasharray="'.($arc*$portion).' '.$arc.'" transform="rotate(-90 80 80)"/>'; }
$ring .= '</svg>';
$bars = '<svg xmlns="http://www.w3.org/2000/svg" width="290" height="185" viewBox="0 0 290 185">';
for ($i=0;$i<=4;$i++) { $y=145-$i*30; $bars .= '<line x1="12" y1="'.$y.'" x2="278" y2="'.$y.'" stroke="#DCE5E8"/>'; }
foreach ([[$conv,'#001A29','Convocados'],[$resp,'#39A900','Respondidos'],[$pend,'#079669','Pendientes']] as $i=>$item) { $x=30+$i*88; $h=120*$item[0]/$max; $y=145-$h; $bars .= '<rect x="'.$x.'" y="'.$y.'" width="46" height="'.$h.'" rx="4" fill="'.$item[1].'"/><text x="'.($x+23).'" y="'.($y-6).'" text-anchor="middle" font-size="12" fill="'.$item[1].'">'.$item[0].'</text><text x="'.($x+23).'" y="164" text-anchor="middle" font-size="10" fill="#001A29">'.$item[2].'</text>'; }
$bars .= '</svg>';

@endphp
<header><div style="color:#62e31d">SIGE ERP · CEFA · REPORTE DE ENCUESTA</div><h1>{{ $encuesta['full_title'] ?? $encuesta['title'] ?? $encuesta['id'] }}</h1><div>{{ $encuesta['id'] }} · {{ $encuesta['status'] ?? '' }} · {{ $encuesta['target'] ?? '' }}</div></header>
<h2>Indicadores de participación</h2>
<table class="kpis"><tr>@foreach(['Convocados'=>$conv,'Respondidos'=>$resp,'Pendientes'=>$pend,'Tasa de respuesta'=>$rate.'%'] as $label=>$value)<td><small>{{ $label }}</small><div class="metric">{{ $value }}</div></td>@endforeach</tr></table>
<table class="charts section"><tr><td style="width:46%;text-align:center;vertical-align:top"><h2>Participación de egresados</h2><img width="160" height="160" src="data:image/svg+xml;base64,{{ base64_encode($ring) }}"/><div class="metric">{{ $rate }}%</div><small>Tasa de respuesta</small><p><span style="color:#39A900">Respondidos: {{ $resp }}</span> · Pendientes: {{ $pend }}</p></td><td style="width:54%;vertical-align:top;text-align:center"><h2>Actividad de la encuesta</h2><img style="width:100%;height:auto" src="data:image/svg+xml;base64,{{ base64_encode($bars) }}"/></td></tr></table>
@forelse($preguntasResultados as $p)<h2>{{ $loop->iteration }}. {{ $p['texto'] }}</h2><small>Participantes: {{ $p['participantes'] }}</small><table><tr><th>Respuesta</th><th>Cantidad</th><th>Porcentaje</th></tr>@foreach($p['respuestas'] as $r)<tr><td>{{ $r['respuesta'] }}</td><td>{{ $r['cantidad'] }}</td><td>{{ $r['porcentaje'] }}%<div class="track" style="height:8px"><div class="bar" style="height:8px;width:{{ max(0,min(100,(float)$r['porcentaje'])) }}%"></div></div></td></tr>@endforeach</table>@foreach($p['respuestas_texto'] as $text)<p>{{ $text }}</p>@endforeach @empty<p>No hay preguntas individuales disponibles para desglosar las respuestas.</p>@endforelse
<small>Sistema Integrado de Gestión de Egresados · CEFA</small></body></html>