{{-- Página de inicio (ruta `/`, `homecontroller`). Contenido fijo: no recibe datos del controlador. --}}
@php
    // Módulos disponibles, con el color que los identifica en toda la interfaz.
    $modules = [
        ['href' => route('visits.index'), 'title' => 'Visitas', 'text' => 'Registra entradas, asigna gafetes y consulta quién está en el edificio.', 'icon' => 'clipboard-list', 'tone' => 'cobalt'],
        ['href' => route('visitors.index'), 'title' => 'Visitantes', 'text' => 'Catálogo de personas externas identificadas por su documento oficial.', 'icon' => 'users', 'tone' => 'sky'],
        ['href' => route('departments.index'), 'title' => 'Departamentos', 'text' => 'Directorio de áreas del edificio y su ubicación por piso.', 'icon' => 'building-2', 'tone' => 'violet'],
        ['href' => route('users.index'), 'title' => 'Usuarios y roles', 'text' => 'Alta de operadores y control de acceso por rol (RBAC).', 'icon' => 'user-cog', 'tone' => 'slate'],
    ];

    // Roles previstos en el sistema.
    $roles = [
        ['title' => 'Administrador', 'text' => 'Control total del sistema, usuarios y métricas globales.', 'icon' => 'shield-user'],
        ['title' => 'Recepción', 'text' => 'Registro de visitantes, gafetes, destino y salida.', 'icon' => 'concierge-bell'],
        ['title' => 'Guardia', 'text' => 'Bitácora de vehículos en la caseta de acceso.', 'icon' => 'shield-check'],
    ];
@endphp

<x-disenos.app title="Inicio">
    <div class="space-y-8">
        {{-- Banner principal con accesos rápidos. --}}
        <section class="relative overflow-hidden rounded-[20px] bg-linear-to-br from-cobalt-600 via-indigo-600 to-blue-700 px-6 py-8 text-white shadow-lg shadow-indigo-500/20 ring-1 ring-inset ring-white/10 sm:px-10 sm:py-10">
            <div class="pointer-events-none absolute -right-16 -top-24 size-72 rounded-full bg-white/10 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-28 right-1/3 size-72 rounded-full bg-sky-400/30 blur-3xl" aria-hidden="true"></div>
            <div class="relative max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#dbe4ff]">Sistema de Registro y Control de Accesos</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Panel principal</h1>
                <p class="mt-3 text-sm leading-6 text-[#dbe4ff] sm:text-base">
                    Administra departamentos, visitantes y visitas desde un solo lugar, con trazabilidad de cada ingreso al edificio.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <x-interfaz.boton :href="route('visits.create')" variant="light" icon="plus">Registrar visita</x-interfaz.boton>
                    <x-interfaz.boton :href="route('visitors.create')" variant="outlineLight" icon="user-plus">Nuevo visitante</x-interfaz.boton>
                </div>
            </div>
        </section>

        {{-- Módulos disponibles: una tarjeta por módulo que enlaza a su sección. --}}
        <section>
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-[0.12em] text-slate-600">Módulos</h2>
            <div class="escalonado grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($modules as $module)
                    <a href="{{ $module['href'] }}" class="group flex flex-col rounded-2xl border border-slate-200/50 bg-surface p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-cobalt-200 hover:shadow-md hover:shadow-slate-900/10 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-cobalt-600/20">
                        <x-interfaz.icono-cuadro :icon="$module['icon']" :tone="$module['tone']" />
                        <h3 class="mt-4 text-base font-bold text-ink">{{ $module['title'] }}</h3>
                        <p class="mt-1.5 flex-1 text-sm leading-6 text-slate-600">{{ $module['text'] }}</p>
                        <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-cobalt-600">
                            Abrir módulo
                            <x-interfaz.icono name="arrow-right" class="size-4 transition-transform group-hover:translate-x-0.5" />
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Información complementaria: módulos futuros y roles del sistema. --}}
        <div class="grid gap-4 lg:grid-cols-5">
            <x-interfaz.tarjeta class="p-6 lg:col-span-3">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-bold text-ink">Próximos módulos</h2>
                    <x-interfaz.insignia tone="amber" icon="construction">En desarrollo</x-interfaz.insignia>
                </div>
                <div class="mt-5 flex gap-4">
                    <x-interfaz.icono-cuadro icon="car" tone="amber" size="sm" />
                    <div>
                        <p class="text-sm font-semibold text-ink">Bitácora vehicular</p>
                        <p class="mt-0.5 text-sm text-slate-600">Placas, marca, color y tipo de vehículo con hora de entrada y salida.</p>
                    </div>
                </div>
            </x-interfaz.tarjeta>

            <x-interfaz.tarjeta class="p-6 lg:col-span-2">
                <h2 class="font-bold text-ink">Roles del sistema</h2>
                <ul class="mt-5 space-y-4">
                    @foreach ($roles as $role)
                        <li class="flex gap-3">
                            <x-interfaz.icono :name="$role['icon']" class="mt-0.5 size-5 shrink-0 text-cobalt-600" />
                            <div>
                                <p class="text-sm font-semibold text-ink">{{ $role['title'] }}</p>
                                <p class="mt-0.5 text-sm text-slate-600">{{ $role['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-interfaz.tarjeta>
        </div>
    </div>
</x-disenos.app>
