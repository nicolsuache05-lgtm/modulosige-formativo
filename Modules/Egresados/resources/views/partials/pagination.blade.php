{{-- Modules/Egresados/resources/views/partials/pagination.blade.php --}}
{{-- COMPONENTE DE PAGINACIÓN INSTITUCIONAL PREMIUM - SENA SIGE --}}

@include('egresados::partials._pagination_styles')

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navegación de páginas" class="sena-pagination-container">
        
        {{-- 1. INFORMACIÓN EN ESPAÑOL Y RESUMEN NUMÉRICO --}}
        <div class="sena-pagination-info">
            <span>Mostrando del</span>
            <span class="sena-count-highlight">{{ number_format($paginator->firstItem(), 0, ',', '.') }}</span>
            <span>al</span>
            <span class="sena-count-highlight">{{ number_format(min($paginator->lastItem(), $paginator->total()), 0, ',', '.') }}</span>
            <span>de</span>
            <span class="sena-count-highlight">{{ number_format($paginator->total(), 0, ',', '.') }}</span>
            <span>registros</span>
        </div>

        {{-- 2. BOTONES NUMÉRICOS COMPACTOS Y ELEVADOS --}}
        <div class="sena-pagination-nav">
            
            {{-- Botón Anterior --}}
            @if ($paginator->onFirstPage())
                <span class="sena-page-btn sena-page-disabled" aria-disabled="true" title="Página anterior">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="sena-page-btn" rel="prev" title="Página anterior">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
            @endif

            {{-- Cálculo Inteligente de Páginas (Máximo 6 botones + puntos) --}}
            @php
                $current = $paginator->currentPage();
                $last = $paginator->lastPage();

                if ($last <= 7) {
                    $pages = range(1, $last);
                } else {
                    $start = max(2, $current - 1);
                    $end = min($last - 1, $current + 1);

                    if ($current <= 3) {
                        $start = 2;
                        $end = 4;
                    } elseif ($current >= $last - 2) {
                        $start = $last - 3;
                        $end = $last - 1;
                    }

                    $pages = [1];
                    if ($start > 2) {
                        $pages[] = '...';
                    }
                    for ($i = $start; $i <= $end; $i++) {
                        $pages[] = $i;
                    }
                    if ($end < $last - 1) {
                        $pages[] = '...';
                    }
                    $pages[] = $last;
                }
            @endphp

            @foreach ($pages as $page)
                @if ($page === '...')
                    <span class="sena-page-dots">…</span>
                @elseif ($page == $current)
                    <span class="sena-page-btn sena-page-active" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="sena-page-btn">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Botón Siguiente --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="sena-page-btn" rel="next" title="Página siguiente">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @else
                <span class="sena-page-btn sena-page-disabled" aria-disabled="true" title="Página siguiente">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </span>
            @endif

        </div>

    </nav>
@endif
