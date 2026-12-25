# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Qué es el proyecto

Sistema de Registro y Control de Accesos (curso de Laravel): registra personas y vehículos que ingresan a un edificio institucional. Módulos: departamentos, visitantes, visitas (gafete, entrada/salida, estado) y usuarios (a medias, ver Estado). Documentación en español. Fuente detallada en `docs/` (auditorías del 2026-12-10, verificadas contra el código):
- `docs/backend_rutas.md`: rutas, carpetas y archivos del backend, hallazgos B1–B19 y pendientes.
- `docs/frontend_rutas.md`: frontend en Blade + Alpine (estructura, componentes, equivalencias con React, reglas). `docs/frontend_rutas_react.md` es la auditoría de la versión anterior.
- `docs/comandos_importantes.md`: referencia de comandos artisan.

`README.md` es solo una presentación básica (sin instalación, pruebas ni estructura de carpetas, a propósito). Los documentos viejos de `docs/` (`ROADMAP_BACKEND_PENDIENTE.md`, `DOCUMENTACION_TECNICA.md`, `MANUAL_USUARIO.md`, `ESPECIFICACION_WIZARD.md`, `DESIGN_SYSTEM.md`) fueron eliminados; recuperables con `git show HEAD:docs/<archivo>`.

Stack: PHP 8.4 / Laravel 13, Blade + Alpine.js 3, Vite 8, Tailwind 4, PostgreSQL en todos los entornos (local, tests y producción).

**Migración en curso (rama `blade-mysql`)**: por indicación del jefe del usuario, el proyecto pasa a Blade y MySQL. El frontend ya está migrado (2026-12-23); **la base de datos todavía es PostgreSQL** (ver Estado). La versión en React + Inertia sigue en `main`. No volver a introducir React ni Inertia en esta rama.

Entorno de desarrollo: el proyecto vive en WSL (Ubuntu) dentro de Windows, en `/home/pablo/proyectos/servicio_social`; los comandos se corren en la terminal de WSL y VS Code usa la extensión remota de WSL. Para abrir el servidor desde Windows, `localhost:8000` suele funcionar directo. Playwright/Chrome en WSL necesita librerías del sistema que se instalan con `sudo`.

## Comandos

```bash
composer run dev                          # servidor + Vite en una terminal (alternativa: `php artisan serve` y `npm run dev` por separado)
npm run build                             # genera public/build (sin esto: "Vite manifest not found")
php artisan migrate --seed                # requiere Postgres local (base servicio_social, rol curso, ver .env) y APP_KEY
composer test                             # limpia config y corre toda la suite
php artisan test --filter=VisitsCrudTest  # un archivo / un método
```

No hay linter de frontend; para PHP está Pint (`vendor/bin/pint`). Las pruebas usan la base Postgres `servicio_social_test` (`phpunit.xml`): Feature tests de los 3 CRUD, `VistasTest` (fichas, usuarios, paginación, errores, avisos) y `Unit/FormatTest`. No ejecutan JavaScript (la plantilla omite Vite en `testing`): el asistente y el diálogo de borrado se comprueban en el navegador.

## Arquitectura

Flujo: `routes/web.php` → Controlador → Servicio → Modelo Eloquent, y el controlador responde con `view('modulo.pagina', datos)` o con una redirección y mensaje flash. No hay API REST ni SPA: cada página es una petición normal.

- **FormRequests** (`app/Http/Requests/{Departments,Visitors,Visits}`) validan, con mensajes en español; el controlador no valida.
- **Servicios** (`app/service/<modulo>/`) concentran el acceso a datos (con eager loading) y se inyectan por constructor en los controladores.
- **Presentación en PHP**: `app/Support/Format.php` (fechas, duración, iniciales) y los enums `app/Enums/{VisitStatus,UserRole}.php` (etiqueta, color, icono y opciones de `<select>`).
- **Vistas** (`resources/views/`, carpetas y archivos en español, minúsculas con guiones):

  | Carpeta | Contenido |
  | --- | --- |
  | `<modulo>/` | Páginas: `departamentos`, `visitantes`, `visitas`, `usuarios`, `inicio`. Nombres fijos: `indice` (listado), `formulario` (alta y edición), `detalle` (ficha) |
  | `components/disenos/` | `app`: plantilla general (barra lateral, avisos). Toda página empieza con `<x-disenos.app title="...">` |
  | `components/interfaz/` | Piezas básicas: `boton` (enlace si recibe `href`), `boton-eliminar`, `dialogo-confirmacion`, `modal`, `tabla` (`tabla.fila`, `tabla.celda`), `tarjeta` (`tarjeta.encabezado`), `tarjeta-estadistica`, `insignia` (`insignia-estado`, `insignia-rol`), `icono`, `icono-cuadro`, `avatar`, `encabezado-pagina`, `estado-vacio`, `paginacion`, `dato-detalle`, `interruptor-tema` |
  | `components/formularios/` | `contenedor` (tarjeta + `<form>`), `campo-texto`, `campo-seleccion`, `seccion`, `acciones`, `panel`, `indicador-pasos`, `boton-enviar`; `campo` y `control` son internos |
  | `components/retroalimentacion/` | `avisos-flash` (mensaje flash `message` y número de errores), `aviso` |
  | `components/visitas/` | Propios de un módulo: `asistente` (alta de visita en 4 pasos) |

- **Alpine.js** (`resources/js/`): `app.js` lo arranca y registra los componentes de `js/componentes/` (`asistenteVisita`, `aviso`, `dialogoConfirmacion`, `interruptorTema`), que se usan con `x-data="nombre"`. Lo trivial va en línea en la vista.
- Iconos: Lucide con `mallardduck/blade-lucide-icons` → `<x-interfaz.icono name="plus" class="size-4" />`.
- Al crear algo nuevo: página → `views/<modulo>/`; pieza reutilizable → `components/interfaz`; formulario → `components/formularios`; componente de un solo módulo → `components/<modulo>/`. Los nombres de props, variables y funciones siguen en inglés.
- Reglas de Blade + Alpine:
  - En componentes `<x-...>` usar `x-on:` y `x-bind:`, no `@click` ni `:disabled` (los dos puntos son expresiones de PHP).
  - Datos de PHP hacia Alpine siempre con `{{ Js::from($valor) }}`. No usar `{!! !!}` con datos de usuarios.
  - Clases de Tailwind escritas completas, nunca armadas con variables.
  - Formularios con `@csrf` y `@method('PUT'|'DELETE')`; `campo-texto` y `campo-seleccion` ya resuelven `old()` y `$errors`.
  - Animaciones en CSS (`animate-entrada`, `animate-panel`, `escalonado` en `app.css`) y `x-transition`.
- Producción: `Dockerfile` multi-etapa (al arrancar corre `migrate --force`, sin seeders). `bootstrap/app.php` confía en el proxy de Render (`trustProxies`) y `AppServiceProvider` fuerza https en producción; sin eso los assets salen por http y la pantalla queda en blanco.

## Modo oscuro

Sin librerías: la clase `dark` en `<html>` (la pone `interruptor-tema`, se guarda en `localStorage` como `tema`, y un script de `components/disenos/app.blade.php` la aplica antes de pintar). En `resources/css/app.css` el bloque `.dark` redefine las variables de color (escala `slate` invertida, tonos suaves de cada color, `--color-surface`), así que las clases existentes no llevan `dark:`. Para fondos de tarjetas, tablas y campos usar `bg-surface` (no `bg-white`); `text-white` sigue siendo blanco fijo para botones de color; sobre paneles azules usar un color fijo (`text-[#dbe4ff]`), no `text-cobalt-100`, porque ese tono se oscurece en modo oscuro. El logo tiene dos versiones (`public/icons/logo.png` y `logo-oscuro.png`, ver `components/disenos/app`): se alternan con `dark:hidden` / `hidden dark:block`. Al añadir un color nuevo con tonos suaves (50/100) o textos 600/700, definir su equivalente en el bloque `.dark`.

## Herramientas de diseño instaladas

Skills de terceros (`frontend-design`, `ui-ux-pro-max`, `karpathy-guidelines` y las que vienen con ellas) en `.agents/skills/`, enlazadas en `.claude/skills/`, y el MCP `shadcn` (config local de Claude Code; es para React, ya no aplica en esta rama). Todo está en `.gitignore` (`/.agents/`, `/.claude/skills/`, `/skills-lock.json`); se reinstalan con `npx skills add`. Al usarlas, respetar la estructura en español y el sistema "Cobalt Flow" de arriba.

## Comentarios en el código

Todo el código propio tiene comentarios breves en español encima de cada bloque lógico (estados, efectos, envíos al servidor, validaciones, renderizado). Al tocar o crear archivos, mantener ese estilo y no cambiar nombres ni lógica solo para comentar.

- **Vistas (`resources/views/`)**: `{{-- ... --}}`; cada componente empieza con un comentario que explica qué hace y sus props.
- **JavaScript (`resources/js/`)**: `// ...` y un JSDoc al inicio de cada archivo.
- **Backend (`app/`, `routes/`, `bootstrap/`, `database/`, `tests/`, `config/`)**: `// ...` dentro de los métodos, sobre llamadas al servicio, reglas de validación, relaciones, migraciones, seeders, factories y claves de configuración; los docblocks de clases y métodos ya existían.
- **`.env` y `.env.example`**: encabezados `# --- Sección ---` sobre cada grupo de variables, sin tocar valores.
- **JSON** (`composer.json`, `package.json`): no admiten comentarios; no se comentan.

## Convenciones y rarezas (no "arreglar" sin pedirlo)

- Nombres no estándar a propósito/por historia (backend; las vistas ya están en español, ver estructura arriba): modelos en minúscula y plural (`departments`, `visitors`, `visits`), `homecontroller`, `Departmentscontroller`, namespace `App\service` (minúscula). Seguirlos al tocar código existente; el renombrado es un refactor final pendiente (B15 en `docs/backend_rutas.md`).
- Rutas en español (`/departamentos`, `/visitantes`, `/visitas`) con nombres en inglés (`visits.index`) y parámetro `{id}` (no route-model binding; los servicios usan `findOrFail`).
- Colores fijos por módulo (Visitas = cobalto, Visitantes = cielo, Departamentos = violeta, Usuarios = ámbar) y por estado (dentro = esmeralda, completado = gris, cancelado = rosa); sistema de diseño "Cobalt Flow" (`#3d52d5`).
- Estados de visita: `dentro | completado | cancelado`; roles de usuario: `admin | recepcion | guardia`.

## Estado (al 2026-12-23)

Hecho: CRUD de departamentos, visitantes y visitas; vistas y rutas de usuarios; frontend completo en Blade + Alpine.js.

Pendiente (detalle y pistas en `docs/backend_rutas.md` §5–6 y `docs/frontend_rutas.md` §8–9):
- **Pasar a MySQL** (siguiente paso acordado): instalar MySQL en WSL, crear `servicio_social` y `servicio_social_test`, y cambiar `.env`, `.env.example`, `phpunit.xml`, `Dockerfile` (`pdo_pgsql` → `pdo_mysql`) y `render.yaml`. No hay SQL propio de Postgres en el código. Render no ofrece MySQL administrado: falta decidir el hosting.
- **No hay autenticación**: todas las rutas son públicas y las FormRequests devuelven `authorize(): true`; la columna `users.role` no se usa. No existe RBAC.
- **Usuarios a medias**: `UserController` no valida (faltan `StoreUserRequest`/`UpdateUserRequest`; un correo repetido da error 500) e ignora el rol que muestra el formulario (`role` tampoco está en `#[Fillable]`; la BD pone `admin` por defecto).
- No existe el módulo de vehículos ni el botón "Marcar Salida".
- `user_id` y `entry_time` de la visita los elige el operador desde el formulario (deberían salir del usuario autenticado y `now()`).
- Producción: el `CMD` del Dockerfile corre `php artisan migrate --force` (antes `migrate:fresh --seed --force`, que borraba la base en cada redeploy; corregido). Como ya no se siembra, la base de producción arranca vacía: no hay usuarios ni departamentos hasta crearlos.
- Las tres claves foráneas de `visits` (`visitor_id`, `department_id`, `user_id`) tienen `ON DELETE CASCADE` (borrar un usuario borraría sus visitas, B6); `APP_LOCALE=en` (los mensajes de validación sin texto propio salen en inglés). La zona horaria es `America/Mexico_City` desde 2026-12-23; lo guardado antes estaba en UTC y se ve 6 h adelantado.
- `departments.name` y `visitors.identification_number` solo son únicos por validación; no hay índice `unique` en la BD (B5).
- `Departmentscontroller::show()` está vacío aunque tiene ruta, y su `index()` no usa el servicio (B14).
- Sin verificar (hipótesis B3/B10): los servicios actualizan con `Modelo::where('id', $id)->update($data)`, que podría saltarse los mutadores de `name`/`full_name` y el cast de fechas; confirmar en `tinker` antes de depender de ello.
- El roadmap viejo (eliminado de `docs/`) numeraba sus brechas B1–B16; esa numeración no coincide con la de `docs/backend_rutas.md`.
