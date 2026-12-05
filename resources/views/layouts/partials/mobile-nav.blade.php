<nav class="app-bottom-nav" aria-label="Navegación principal">
    <a href="{{ route('ranking.index') }}" class="app-nav-item @if (request()->routeIs('ranking.*')) active @endif" @if (request()->routeIs('ranking.*')) aria-current="page" @endif>
        <i class="ri-trophy-line" aria-hidden="true"></i><span>Ranking</span>
    </a>
    <a href="{{ route('dashboard') }}" class="app-nav-item @if (request()->routeIs('dashboard')) active @endif" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
        <i class="ri-dashboard-2-line" aria-hidden="true"></i><span>Tablero</span>
    </a>
    <a class="app-nav-item app-nav-register" @if (request()->routeIs('dashboard')) href="#modalPleitoMovil" data-bs-toggle="modal" @else href="{{ route('dashboard', ['abrir' => 'modalPleitoMovil']) }}" @endif>
        <i class="ri-add-line" aria-hidden="true"></i><span>Registrar</span>
    </a>
    <a class="app-nav-item" @if (request()->routeIs('dashboard')) href="#modalVSDia" data-bs-toggle="modal" @else href="{{ route('dashboard', ['abrir' => 'modalVSDia']) }}" @endif>
        <i class="ri-sword-line" aria-hidden="true"></i><span>Versus</span>
    </a>
    <button type="button" class="app-nav-item @if (request()->routeIs('players.*', 'imagenes.*')) active @endif" data-bs-toggle="offcanvas" data-bs-target="#app-menu" aria-controls="app-menu" aria-label="Abrir más opciones">
        <i class="ri-menu-4-line" aria-hidden="true"></i><span>Más</span>
    </button>
</nav>
