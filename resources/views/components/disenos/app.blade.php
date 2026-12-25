{{--
    Plantilla general: documento HTML, barra lateral (barra superior en móvil), avisos y contenido.
    Todas las páginas empiezan con <x-disenos.app title="...">.
    - title: título de la pestaña («<título> · Control de Accesos»).
--}}
@props(['title'])

@php
    // Módulos disponibles; `active` indica qué rutas resaltan el enlace.
    $navigation = [
        ['label' => 'Inicio', 'href' => url('/'), 'icon' => 'layout-dashboard', 'active' => request()->is('/')],
        ['label' => 'Visitas', 'href' => route('visits.index'), 'icon' => 'clipboard-list', 'active' => request()->routeIs('visits.*')],
        ['label' => 'Visitantes', 'href' => route('visitors.index'), 'icon' => 'users', 'active' => request()->routeIs('visitors.*')],
        ['label' => 'Departamentos', 'href' => route('departments.index'), 'icon' => 'building-2', 'active' => request()->routeIs('departments.*')],
        ['label' => 'Usuarios', 'href' => route('users.index'), 'icon' => 'user-cog', 'active' => request()->routeIs('users.*')],
    ];

    // Módulos del diseño que aún no existen (ver docs/backend_rutas.md).
    $upcoming = [
        ['label' => 'Vehículos', 'icon' => 'car'],
    ];
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} · Control de Accesos</title>
    <link rel="icon" type="image/png" href="{{ asset('icons/global.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    {{-- Aplica el tema guardado (o el del sistema) antes de pintar, para evitar el parpadeo blanco. --}}
    <script>
        (function () {
            var guardado = localStorage.getItem('tema');
            var oscuro = guardado ? guardado === 'oscuro' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', oscuro);
        })();
    </script>
    {{-- Las pruebas no necesitan los assets compilados. --}}
    @unless (app()->environment('testing'))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endunless
</head>
<body class="min-h-screen bg-slate-50 text-ink antialiased">
    {{-- Fondo con profundidad: degradado radial desde la esquina superior derecha + brillo cobalto. --}}
    <div class="pointer-events-none fixed inset-0 bg-radial-[ellipse_at_top_right] from-indigo-50/70 via-slate-50 to-slate-100" aria-hidden="true"></div>
    <div class="pointer-events-none fixed -left-40 -top-40 size-[32rem] rounded-full bg-cobalt-100/40 blur-3xl" aria-hidden="true"></div>

    <div class="relative flex min-h-screen flex-col md:flex-row">
        {{-- Barra lateral (barra superior en móvil): logo, navegación y tarjeta con la versión. --}}
        <aside class="z-20 flex w-full flex-col border-b border-slate-200/60 bg-surface px-4 py-3 shadow-[0_1px_12px_rgb(15_23_42/0.04)] md:sticky md:top-0 md:h-screen md:w-64 md:shrink-0 md:border-b-0 md:border-r md:px-5 md:py-6 md:shadow-[1px_0_16px_rgb(15_23_42/0.05)]">
            {{-- Cabecera de la barra: logo y botón de modo claro/oscuro. --}}
            <div class="flex items-center justify-between">
                <a href="{{ url('/') }}" class="inline-flex rounded-lg p-1 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-cobalt-600/20">
                    {{-- Dos versiones del logo: la clara se oculta en modo oscuro y viceversa. --}}
                    <img src="{{ asset('icons/logo.png') }}" alt="Control de Acceso" class="h-8 w-auto object-contain dark:hidden">
                    <img src="{{ asset('icons/logo-oscuro.png') }}" alt="Control de Acceso" class="hidden h-8 w-auto object-contain dark:block">
                </a>
                <x-interfaz.interruptor-tema />
            </div>

            {{-- Navegación principal: un enlace por módulo; el de la página actual se resalta. --}}
            <nav class="-mx-1 mt-3 flex gap-1 overflow-x-auto px-1 pb-1 md:mx-0 md:mt-8 md:block md:space-y-1 md:overflow-visible md:p-0" aria-label="Principal">
                <p class="mb-2 hidden px-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500 md:block">Operación</p>
                @foreach ($navigation as $item)
                    <a
                        href="{{ $item['href'] }}"
                        {{-- En móvil la barra se desplaza: el enlace activo se lleva a la parte visible. --}}
                        @if ($item['active']) aria-current="page" x-data x-init="$el.scrollIntoView({ inline: 'center', block: 'nearest' })" @endif
                        @class([
                            'group relative flex shrink-0 items-center gap-3 rounded-[10px] px-3 py-2 text-sm font-medium transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-cobalt-600/20',
                            'bg-cobalt-600 text-white shadow-md shadow-cobalt-600/25' => $item['active'],
                            'text-slate-600 hover:bg-slate-100 hover:text-ink' => ! $item['active'],
                        ])
                    >
                        <x-interfaz.icono :name="$item['icon']" :class="'size-4.5 transition-transform duration-200 group-hover:scale-110 '.($item['active'] ? 'text-white' : 'text-slate-400 group-hover:text-cobalt-600')" />
                        {{ $item['label'] }}
                    </a>
                @endforeach

                {{-- Módulos futuros: se muestran bloqueados y sin enlace. --}}
                <p class="mb-2 mt-7 hidden px-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500 md:block">Próximamente</p>
                @foreach ($upcoming as $item)
                    <span class="hidden cursor-not-allowed items-center gap-3 rounded-[10px] px-3 py-2 text-sm font-medium text-slate-400 md:flex" title="Módulo en desarrollo">
                        <x-interfaz.icono :name="$item['icon']" class="size-4.5 text-slate-300" />
                        {{ $item['label'] }}
                        <x-interfaz.icono name="lock" class="ml-auto size-3.5 text-slate-300" />
                    </span>
                @endforeach
            </nav>

            <div class="mt-auto hidden rounded-xl border border-cobalt-100 bg-linear-to-br from-cobalt-50 to-surface p-3.5 shadow-sm md:block">
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex size-8 items-center justify-center rounded-lg bg-cobalt-600 text-white shadow-md shadow-cobalt-600/25">
                        <x-interfaz.icono name="shield-check" class="size-4" />
                    </span>
                    <div class="leading-tight">
                        <p class="text-xs font-bold text-ink">Control de Accesos</p>
                        <p class="text-[11px] font-medium text-slate-500">Registro institucional · v1.0</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Área de contenido: aquí va cada página. --}}
        <main class="min-w-0 flex-1 px-4 py-6 sm:px-6 md:px-10 md:py-10">
            <div class="mx-auto w-full max-w-6xl animate-entrada">
                {{ $slot }}
            </div>
        </main>
    </div>

    <x-retroalimentacion.avisos-flash />
</body>
</html>
