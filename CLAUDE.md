# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Qué es el proyecto

Sistema de Registro y Control de Accesos (curso de Laravel): registra personas y vehículos que ingresan a un edificio institucional. Módulos: departamentos, visitantes y visitas (gafete, entrada/salida, estado). Documentación en español. Fuente detallada en `docs/` (auditorías del 2026-12-10, verificadas contra el código):
- `docs/backend_rutas.md`: rutas, carpetas y archivos del backend, hallazgos B1–B19 y pendientes.
- `docs/frontend_rutas.md`: estructura y archivos de `resources/`, hallazgos del frontend.
- `docs/comandos_importantes.md`: referencia de comandos artisan.

`README.md` sigue citando documentos eliminados de `docs/` (`ROADMAP_BACKEND_PENDIENTE.md`, `DOCUMENTACION_TECNICA.md`, `MANUAL_USUARIO.md`, `ESPECIFICACION_WIZARD.md`, `DESIGN_SYSTEM.md`); recuperables con `git show HEAD:docs/<archivo>`.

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
- **Páginas React**: el nombre en `Inertia::render('Visits/Index')` corresponde a `resources/js/Pages/Visits/Index.jsx`. `Components/UI` y `Components/Forms` son presentacionales (solo props). Los flash messages se comparten en `HandleInertiaRequests` y se muestran con `FlashToaster` (sonner).
- Producción: `Dockerfile` multi-etapa (el README dice que al arrancar corre `migrate --force`; el Dockerfile real hace `migrate:fresh --seed`, ver "Estado"). `bootstrap/app.php` confía en el proxy de Render (`trustProxies`) y `AppServiceProvider` fuerza https en producción; sin eso los assets salen por http y la pantalla queda en blanco.

## Convenciones y rarezas (no "arreglar" sin pedirlo)

- Nombres no estándar a propósito/por historia: modelos en minúscula y plural (`departments`, `visitors`, `visits`), `homecontroller`, `Departmentscontroller`, namespace `App\service` (minúscula). Seguirlos al tocar código existente; el renombrado es un refactor final pendiente (B15 en `docs/backend_rutas.md`).
- Rutas en español (`/departamentos`, `/visitantes`, `/visitas`) con nombres en inglés (`visits.index`) y parámetro `{id}` (no route-model binding; los servicios usan `findOrFail`).
- Colores fijos por módulo (Visitas = cobalto, Visitantes = cielo, Departamentos = violeta) y por estado (dentro = esmeralda, completado = gris, cancelado = rosa); sistema de diseño "Cobalt Flow" (`#3d52d5`).
- Estados de visita: `dentro | completado | cancelado`; roles de usuario: `admin | recepcion | guardia`.

## Estado (al 2026-12-10)

Hecho: CRUD de departamentos, visitantes y visitas con UI React (último commit: rediseño con `VisitWizard`, `Modal`, `Stepper`, animaciones framer-motion).

Pendiente (detalle y pistas en `docs/backend_rutas.md` §5–6 y `docs/frontend_rutas.md` §6–7):
- **No hay autenticación**: todas las rutas son públicas y las FormRequests devuelven `authorize(): true`; la columna `users.role` no se usa. No existe RBAC.
- `UserController` es plantilla vacía sin rutas. No existe el módulo de vehículos ni el botón "Marcar Salida".
- `user_id` y `entry_time` de la visita los elige el operador desde el formulario (deberían salir del usuario autenticado y `now()`).
- **Riesgo en producción**: el `CMD` del Dockerfile (línea 78) ejecuta `php artisan migrate:fresh --seed --force`, lo que borra toda la base de datos en cada arranque/redeploy y siembra un usuario con contraseña conocida (`guardia@registro.test` / `password`). El README afirma que ya no se siembra y que solo corre `migrate --force`, pero el Dockerfile no coincide (commits recientes "Fix: dockerfile"). Corregirlo antes de usar datos reales o activar login (B1).
- Las tres claves foráneas de `visits` (`visitor_id`, `department_id`, `user_id`) tienen `ON DELETE CASCADE` (borrar un usuario borraría sus visitas, B6); `config/app.php` usa timezone UTC y `APP_LOCALE=en`.
- `departments.name` y `visitors.identification_number` solo son únicos por validación; no hay índice `unique` en la BD (B5).
- `Departmentscontroller::show()` está vacío aunque tiene ruta, y su `index()` no usa el servicio (B14).
- Sin verificar (hipótesis B3/B10): los servicios actualizan con `Modelo::where('id', $id)->update($data)`, que podría saltarse los mutadores de `name`/`full_name` y el cast de fechas; confirmar en `tinker` antes de depender de ello.
- El roadmap viejo (eliminado de `docs/`) numeraba sus brechas B1–B16; esa numeración no coincide con la de `docs/backend_rutas.md`.
