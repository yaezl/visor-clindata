<header class="topbar">

    <button type="button" class="topbar-menu-btn" data-sidebar-open
        aria-controls="appSidebar" aria-expanded="false" aria-label="Abrir menú">
        <i class="bi bi-list"></i>
    </button>

    <div class="topbar-text">

        <div class="topbar-title">

            Sistema Hospitalario

        </div>

        <h3 class="topbar-greeting text-truncate">

            Hola,
            {{ Auth::user()->personal?->persona?->nombres ?? 'Profesional' }}
            {{ Auth::user()->personal?->persona?->apellidos ?? '' }}
        </h3>

    </div>

    <div class="topbar-user">

        <div class="avatar">

            @php
                $nombres   = Auth::user()->personal?->persona?->nombres ?? 'P';
                $apellidos = Auth::user()->personal?->persona?->apellidos ?? '';
                $iniciales = strtoupper(
                    substr($nombres, 0, 1) . substr($apellidos, 0, 1)
                );
            @endphp
            {{ $iniciales }}

        </div>

    </div>

</header>