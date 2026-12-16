# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Qué es el proyecto

Sistema de Registro y Control de Accesos (curso de Laravel): registra personas y vehículos que ingresan a un edificio institucional. Módulos: departamentos, visitantes y visitas (gafete, entrada/salida, estado). Documentación en español. Fuente detallada en `docs/` (auditorías del 2026-12-10, verificadas contra el código):
- `docs/backend_rutas.md`: rutas, carpetas y archivos del backend, hallazgos B1–B19 y pendientes.
- `docs/frontend_rutas.md`: estructura y archivos de `resources/`, hallazgos del frontend.
- `docs/comandos_importantes.md`: referencia de comandos artisan.

`README.md` es solo una presentación básica (sin instalación, pruebas ni estructura de carpetas, a propósito). Los documentos viejos de `docs/` (`ROADMAP_BACKEND_PENDIENTE.md`, `DOCUMENTACION_TECNICA.md`, `MANUAL_USUARIO.md`, `ESPECIFICACION_WIZARD.md`, `DESIGN_SYSTEM.md`) fueron eliminados; recuperables con `git show HEAD:docs/<archivo>`.

Stack: PHP 8.4 / Laravel 13, Inertia.js 3 + React 19, Vite 8, Tailwind 4, PostgreSQL en todos los entornos (local, tests y producción; SQLite eliminado).

Entorno de desarrollo: el proyecto vive en WSL (Ubuntu) dentro de Windows, en `/home/pablo/proyectos/servicio_social`; los comandos se corren en la terminal de WSL y VS Code usa la extensión remota de WSL. Para abrir el servidor desde Windows, `localhost:8000` suele funcionar directo. Playwright/Chrome en WSL necesita librerías del sistema que se instalan con `sudo`.

## Comandos

```bash
composer run dev                          # servidor + Vite en una terminal (alternativa: `php artisan serve` y `npm run dev` por separado)
npm run build                             # genera public/build (sin esto: "Vite manifest not found")
php artisan migrate --seed                # requiere Postgres local (base servicio_social, rol curso, ver .env) y APP_KEY
composer test                             # limpia config y corre toda la suite
php artisan test --filter=VisitsCrudTest  # un archivo / un método
```

No hay linter ni tests de frontend configurados. Las pruebas usan la base Postgres `servicio_social_test` (`phpunit.xml`); hay solo Feature tests de los 3 CRUD.

## Arquitectura

Flujo: `routes/web.php` → Controlador → Servicio → Modelo Eloquent, y el controlador responde con `Inertia::render('Modulo/Pagina', props)`. No hay API REST ni vistas Blade salvo `resources/views/app.blade.php` (raíz de la SPA).

- **FormRequests** (`app/Http/Requests/{Departments,Visitors,Visits}`) validan, con mensajes en español; el controlador no valida.
- **Servicios** (`app/service/<modulo>/`) concentran el acceso a datos (con eager loading) y se inyectan por constructor en los controladores.
- **Páginas React**: el nombre en `Inertia::render('Visitas/Indice')` corresponde a `resources/js/Paginas/Visitas/Indice.jsx`. `Componentes/Interfaz` y `Componentes/Formularios` son presentacionales (solo props). Los flash messages se comparten en `HandleInertiaRequests` y se muestran con `AvisosFlash` (sonner).
- **Estructura de `resources/js/`** (carpetas y archivos en español, PascalCase sin acentos; los componentes React deben empezar con mayúscula). El punto de entrada `app.jsx` y `bootstrap.js` conservan su nombre. `config/inertia.php` apunta a `js/Paginas`.

  | Carpeta | Contenido |
  | --- | --- |
  | `Paginas/<Modulo>/` | Una carpeta por módulo (`Departamentos`, `Visitantes`, `Visitas`, `Inicio`). Nombres fijos: `Indice` (listado), `Formulario` (alta y edición), `Detalle` (ficha) |
  | `Disenos/` | Plantilla general: `DisenoApp` (barra lateral, navegación) |
  | `Componentes/Interfaz/` | Piezas básicas: `Boton` (`EnlaceBoton`), `Tarjeta` (`EncabezadoTarjeta`), `Tabla` (`EncabezadoTabla`, `CuerpoTabla`, `FilaTabla`, `Celda`), `Insignia` (`InsigniaEstado`), `Modal` (`DialogoConfirmacion`), `Paginacion`, `InterruptorTema`, `EncabezadoPagina`, `EstadoVacio`, `TarjetaEstadistica`, `DatoDetalle`, `IconoCuadro`, `Avatar` |
  | `Componentes/Formularios/` | `CampoFormulario` (`CampoTexto`, `CampoSeleccion`), `ContenedorFormulario` (`PanelFormulario`, `SeccionFormulario`, `AccionesFormulario`), `IndicadorPasos` |
  | `Componentes/Retroalimentacion/` | `AvisosFlash` |
  | `Componentes/Visitas/` | Componentes propios de un módulo: `AsistenteVisita` |
  | `utilidades/` | Funciones sin JSX: `formato` (fechas, iniciales), `movimiento` (animaciones framer-motion), `estadoVisita` (colores e iconos por estado) |

  Al crear algo nuevo: página → `Paginas/<Modulo>/`; pieza reutilizable → `Componentes/Interfaz`; formulario → `Componentes/Formularios`; componente de un solo módulo → `Componentes/<Modulo>/`. Los nombres de props, variables y funciones de `utilidades/` siguen en inglés.
- Producción: `Dockerfile` multi-etapa (al arrancar corre `migrate --force`, sin seeders). `bootstrap/app.php` confía en el proxy de Render (`trustProxies`) y `AppServiceProvider` fuerza https en producción; sin eso los assets salen por http y la pantalla queda en blanco.

## Modo oscuro

Sin librerías: la clase `dark` en `<html>` (la pone `InterruptorTema`, se guarda en `localStorage` como `tema`, y un script de `app.blade.php` la aplica antes de pintar). En `resources/css/app.css` el bloque `.dark` redefine las variables de color (escala `slate` invertida, tonos suaves de cada color, `--color-surface`), así que las clases existentes no llevan `dark:`. Para fondos de tarjetas, tablas y campos usar `bg-surface` (no `bg-white`); `text-white` sigue siendo blanco fijo para botones de color; sobre paneles azules usar un color fijo (`text-[#dbe4ff]`), no `text-cobalt-100`, porque ese tono se oscurece en modo oscuro. El logo tiene dos versiones (`public/icons/logo.png` y `logo-oscuro.png`, ver `DisenoApp`): se alternan con `dark:hidden` / `hidden dark:block`. Al añadir un color nuevo con tonos suaves (50/100) o textos 600/700, definir su equivalente en el bloque `.dark`.

## Herramientas de diseño instaladas

Skills de terceros (`frontend-design`, `ui-ux-pro-max`, `karpathy-guidelines` y las que vienen con ellas) en `.agents/skills/`, enlazadas en `.claude/skills/`, y el MCP `shadcn` (config local de Claude Code). Todo está en `.gitignore` (`/.agents/`, `/.claude/skills/`, `/skills-lock.json`); se reinstalan con `npx skills add`. Al usarlas, respetar la estructura en español y el sistema "Cobalt Flow" de arriba.

## Comentarios en el código

Todo el código propio tiene comentarios breves en español encima de cada bloque lógico (estados, efectos, envíos al servidor, validaciones, renderizado). Al tocar o crear archivos, mantener ese estilo y no cambiar nombres ni lógica solo para comentar.

- **Frontend (`resources/js/`)**: `// ...` en JS y `{/* ... */}` dentro del JSX. Además cada componente conserva su JSDoc.
- **Backend (`app/`, `routes/`, `bootstrap/`, `database/`, `tests/`, `config/`)**: `// ...` dentro de los métodos, sobre llamadas al servicio, reglas de validación, relaciones, migraciones, seeders, factories y claves de configuración; los docblocks de clases y métodos ya existían.
- **`.env` y `.env.example`**: encabezados `# --- Sección ---` sobre cada grupo de variables, sin tocar valores.
- **JSON** (`composer.json`, `package.json`): no admiten comentarios; no se comentan.

## Convenciones y rarezas (no "arreglar" sin pedirlo)

- Nombres no estándar a propósito/por historia (backend; el frontend ya se renombró a español, ver estructura arriba): modelos en minúscula y plural (`departments`, `visitors`, `visits`), `homecontroller`, `Departmentscontroller`, namespace `App\service` (minúscula). Seguirlos al tocar código existente; el renombrado es un refactor final pendiente (B15 en `docs/backend_rutas.md`).
- Rutas en español (`/departamentos`, `/visitantes`, `/visitas`) con nombres en inglés (`visits.index`) y parámetro `{id}` (no route-model binding; los servicios usan `findOrFail`).
- Colores fijos por módulo (Visitas = cobalto, Visitantes = cielo, Departamentos = violeta) y por estado (dentro = esmeralda, completado = gris, cancelado = rosa); sistema de diseño "Cobalt Flow" (`#3d52d5`).
- Estados de visita: `dentro | completado | cancelado`; roles de usuario: `admin | recepcion | guardia`.

## Estado (al 2026-12-10)

Hecho: CRUD de departamentos, visitantes y visitas con UI React (último commit: rediseño con `AsistenteVisita`, `Modal`, `IndicadorPasos`, animaciones framer-motion).

Pendiente (detalle y pistas en `docs/backend_rutas.md` §5–6 y `docs/frontend_rutas.md` §6–7):
- **No hay autenticación**: todas las rutas son públicas y las FormRequests devuelven `authorize(): true`; la columna `users.role` no se usa. No existe RBAC.
- `UserController` es plantilla vacía sin rutas. No existe el módulo de vehículos ni el botón "Marcar Salida".
- `user_id` y `entry_time` de la visita los elige el operador desde el formulario (deberían salir del usuario autenticado y `now()`).
- Producción: el `CMD` del Dockerfile corre `php artisan migrate --force` (antes `migrate:fresh --seed --force`, que borraba la base en cada redeploy; corregido). Como ya no se siembra, la base de producción arranca vacía: no hay usuarios ni departamentos hasta crearlos.
- Las tres claves foráneas de `visits` (`visitor_id`, `department_id`, `user_id`) tienen `ON DELETE CASCADE` (borrar un usuario borraría sus visitas, B6); `config/app.php` usa timezone UTC y `APP_LOCALE=en`.
- `departments.name` y `visitors.identification_number` solo son únicos por validación; no hay índice `unique` en la BD (B5).
- `Departmentscontroller::show()` está vacío aunque tiene ruta, y su `index()` no usa el servicio (B14).
- Sin verificar (hipótesis B3/B10): los servicios actualizan con `Modelo::where('id', $id)->update($data)`, que podría saltarse los mutadores de `name`/`full_name` y el cast de fechas; confirmar en `tinker` antes de depender de ello.
- El roadmap viejo (eliminado de `docs/`) numeraba sus brechas B1–B16; esa numeración no coincide con la de `docs/backend_rutas.md`.
