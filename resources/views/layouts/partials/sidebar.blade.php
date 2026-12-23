@php
    // Los modales viven en el tablero; desde otros modulos el enlace lleva al tablero y lo abre alli.
    $modalLink = function (string $id) {
        $localModals = request()->routeIs('players.*') ? ['modalPlayer'] : [];

        if (request()->routeIs('dashboard') || in_array($id, $localModals, true)) {
            return 'href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#'.$id.'"';
        }

        return 'href="'.e(route('dashboard', ['abrir' => $id])).'"';
    };
@endphp
<div class="app-menu navbar-menu offcanvas offcanvas-start mobile-menu" id="app-menu" tabindex="-1" aria-labelledby="app-menu-title">
    <div class="offcanvas-header">
        <h5 id="app-menu-title" class="mb-0">Tu arena SF2</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar menú"></button>
    </div>
    <div class="navbar-brand-box">
        <a href="{{ route('ranking.index') }}" class="logo logo-dark">
            <span class="logo-sm"><span class="fw-bold fs-16 brand-text-sm">SF2</span></span>
            <span class="logo-lg"><span class="fw-bold fs-18 text-dark brand-text">Street Fighter 2</span></span>
        </a>
        <a href="{{ route('ranking.index') }}" class="logo logo-light">
            <span class="logo-sm"><span class="fw-bold fs-16 brand-text-sm">SF2</span></span>
            <span class="logo-lg"><span class="fw-bold fs-18 text-white brand-text">Street Fighter 2</span></span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span>Menu</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebar-ranking @if (request()->routeIs('ranking.*')) active @endif" href="{{ route('ranking.index') }}">
                        <i class="ri-trophy-line"></i> <span>Ranking</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebar-dashboard @if (request()->routeIs('dashboard')) active @endif" href="{{ route('dashboard') }}">
                        <i class="ri-dashboard-2-line"></i> <span>Tablero</span>
                    </a>
                </li>
                @if (auth()->user()->is_admin)
                <li class="nav-item">
                    <a class="nav-link menu-link sidebar-players @if (request()->routeIs('players.*')) active @endif" href="{{ route('players.index') }}">
                        <i class="ri-team-line"></i> <span>Players</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebar-images @if (request()->routeIs('imagenes.*')) active @endif" href="{{ route('imagenes.index') }}">
                        <i class="ri-image-line"></i> <span>Imagenes</span>
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <a class="nav-link menu-link sidebar-season" {!! $modalLink('modalTemporada') !!}>
                        <i class="ri-calendar-event-line"></i> <span>Temporada {{ $season ?? now()->year }}</span>
                    </a>
                </li>

                <li class="menu-title"><i class="ri-more-fill"></i> <span>Registro</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebar-match" {!! $modalLink('modalPleitoMovil') !!}>
                        <i class="ri-sword-line"></i> <span>Registrar Pleito</span>
                    </a>
                </li>
                @if (auth()->user()->is_admin)
                <li class="nav-item">
                    <a class="nav-link menu-link sidebar-register-player" {!! $modalLink('modalPlayer') !!}>
                        <i class="ri-user-add-line"></i> <span>Registrar Player</span>
                    </a>
                </li>
                @endif

                <li class="menu-title"><i class="ri-more-fill"></i> <span>Consultas</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebar-report" {!! $modalLink('modalReporteDia') !!}>
                        <i class="ri-file-list-3-line"></i> <span>Reporte del Dia</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebar-report" {!! $modalLink('modalReporteSeason') !!}>
                        <i class="ri-trophy-line"></i> <span>Reporte Season</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebar-versus" {!! $modalLink('modalVSDia') !!}>
                        <i class="ri-team-line"></i> <span>VS</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebar-stats" {!! $modalLink('modalEstadisticas') !!}>
                        <i class="ri-bar-chart-2-line"></i> <span>Estadisticas</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebar-points" {!! $modalLink('modalRankingPuntos') !!}>
                        <i class="ri-trophy-line"></i> <span>Ranking por puntos</span>
                    </a>
                </li>
            </ul>
            @include('layouts.partials.pwa-install')
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>
