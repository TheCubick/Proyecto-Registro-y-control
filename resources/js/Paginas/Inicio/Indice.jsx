/**
 * Página de inicio (ruta `/`, `homecontroller`).
 *
 * Presenta accesos rápidos a las tareas frecuentes, los módulos disponibles,
 * los módulos en desarrollo y el resumen de los roles del sistema.
 * No recibe props del backend.
 */
import { Head, Link } from "@inertiajs/react";
import { m } from "framer-motion";
import {
    ArrowRight,
    Building2,
    Car,
    ClipboardList,
    Construction,
    ConciergeBell,
    Plus,
    ShieldCheck,
    ShieldUser,
    UserCog,
    UserPlus,
    Users,
    icons,
} from "lucide-react";
import Insignia from "../../Componentes/Interfaz/Insignia";
import { EnlaceBoton } from "../../Componentes/Interfaz/Boton";
import Tarjeta from "../../Componentes/Interfaz/Tarjeta";
import IconoCuadro from "../../Componentes/Interfaz/IconoCuadro";
import {
    cardHover,
    staggerContainer,
    staggerItem,
} from "../../utilidades/movimiento";
import DisenoApp from "../../Disenos/DisenoApp";
import { text, title } from "framer-motion/client";

// Enlace de Inertia con animación, usado en las tarjetas de módulo.
const MotionLink = m.create(Link);

const MODULES = [
    {
        href: "/visitas",
        title: "Visitas",
        text: "Registra entradas, asigna gafetes y consulta quién está en el edificio.",
        icon: ClipboardList,
        tone: "cobalt",
    },
    {
        href: "/visitantes",
        title: "Visitantes",
        text: "Catálogo de personas externas identificadas por su documento oficial.",
        icon: Users,
        tone: "sky",
    },
    {
        href: "/departamentos",
        title: "Departamentos",
        text: "Directorio de áreas del edificio y su ubicación por piso.",
        icon: Building2,
        tone: "violet",
    },
    {
        title: "Usuarios y roles",
        text: "Alta de operadores y control de acceso por rol (RBAC).",
        icon: UserCog,
        tone: "slate",
    },
];

const UPCOMING = [
    {
        title: "Bitácora vehicular",
        text: "Placas, marca, color y tipo de vehículo con hora de entrada y salida.",
        icon: Car,
        tone: "amber",
    },
];

const ROLES = [
    {
        title: "Administrador",
        text: "Control total del sistema, usuarios y métricas globales.",
        icon: ShieldUser,
    },
    {
        title: "Recepción",
        text: "Registro de visitantes, gafetes, destino y salida.",
        icon: ConciergeBell,
    },
    {
        title: "Guardia",
        text: "Bitácora de vehículos en la caseta de acceso.",
        icon: ShieldCheck,
    },
];

export default function Indice() {
    // Página estática: no recibe datos del servidor; todo su contenido está definido arriba en este archivo.
    return (
        <DisenoApp>
            <Head title="Inicio" />
            <div className="space-y-8">
                {/* Banner principal con accesos rápidos. */}
                <m.section
                    variants={staggerItem}
                    className="relative overflow-hidden rounded-[20px] bg-linear-to-br from-cobalt-600 via-indigo-600 to-blue-700 px-6 py-8 text-white shadow-lg shadow-indigo-500/20 ring-1 ring-inset ring-white/10 sm:px-10 sm:py-10"
                >
                    <div
                        className="pointer-events-none absolute -right-16 -top-24 size-72 rounded-full bg-white/10 blur-3xl"
                        aria-hidden="true"
                    />
                    <div
                        className="pointer-events-none absolute -bottom-28 right-1/3 size-72 rounded-full bg-sky-400/30 blur-3xl"
                        aria-hidden="true"
                    />
                    <div className="relative max-w-2xl">
                        <p className="text-xs font-semibold uppercase tracking-[0.16em] text-[#dbe4ff]">
                            Sistema de Registro y Control de Accesos
                        </p>
                        <h1 className="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">
                            Panel principal
                        </h1>
                        <p className="mt-3 text-sm leading-6 text-[#dbe4ff] sm:text-base">
                            Administra departamentos, visitantes y visitas desde
                            un solo lugar, con trazabilidad de cada ingreso al
                            edificio.
                        </p>
                        <div className="mt-6 flex flex-wrap gap-3">
                            <EnlaceBoton
                                href="/visitas/crear"
                                variant="light"
                                icon={Plus}
                            >
                                Registrar visita
                            </EnlaceBoton>
                            <EnlaceBoton
                                href="/visitantes/crear"
                                variant="outlineLight"
                                icon={UserPlus}
                            >
                                Nuevo visitante
                            </EnlaceBoton>
                        </div>
                    </div>
                </m.section>

                {/* Módulos disponibles: una tarjeta por módulo que enlaza a su sección. */}
                <section>
                    <h2 className="mb-4 text-sm font-semibold uppercase tracking-[0.12em] text-slate-600">
                        Módulos
                    </h2>
                    <m.div
                        variants={staggerContainer(0.08)}
                        className="grid gap-4 md:grid-cols-3"
                    >
                        {/* Una tarjeta por módulo. */}
                        {MODULES.map((module) => (
                            <MotionLink
                                key={module.href}
                                href={module.href}
                                variants={staggerItem}
                                {...cardHover}
                                className="group flex flex-col rounded-2xl border border-slate-200/50 bg-surface p-6 shadow-sm transition-[border-color,box-shadow] duration-200 hover:border-cobalt-200 hover:shadow-md hover:shadow-slate-900/10 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-cobalt-600/20"
                            >
                                <IconoCuadro
                                    icon={module.icon}
                                    tone={module.tone}
                                />
                                <h3 className="mt-4 text-base font-bold text-ink">
                                    {module.title}
                                </h3>
                                <p className="mt-1.5 flex-1 text-sm leading-6 text-slate-600">
                                    {module.text}
                                </p>
                                <span className="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-cobalt-600">
                                    Abrir módulo
                                    <ArrowRight
                                        className="size-4 transition-transform group-hover:translate-x-0.5"
                                        aria-hidden="true"
                                    />
                                </span>
                            </MotionLink>
                        ))}
                    </m.div>
                </section>

                {/* Información complementaria: módulos futuros y roles del sistema. */}
                <div className="grid gap-4 lg:grid-cols-5">
                    <Tarjeta className="p-6 lg:col-span-3">
                        <div className="flex items-center justify-between gap-3">
                            <h2 className="font-bold text-ink">
                                Próximos módulos
                            </h2>
                            <Insignia tone="amber" icon={Construction}>
                                En desarrollo
                            </Insignia>
                        </div>
                        <ul className="mt-5 space-y-4">
                            {/* Lista de módulos que aún no existen. */}
                            {UPCOMING.map((item) => (
                                <li key={item.title} className="flex gap-4">
                                    <IconoCuadro
                                        icon={item.icon}
                                        tone={item.tone}
                                        size="sm"
                                    />
                                    <div>
                                        <p className="text-sm font-semibold text-ink">
                                            {item.title}
                                        </p>
                                        <p className="mt-0.5 text-sm text-slate-600">
                                            {item.text}
                                        </p>
                                    </div>
                                </li>
                            ))}
                        </ul>
                    </Tarjeta>

                    <Tarjeta className="p-6 lg:col-span-2">
                        <h2 className="font-bold text-ink">
                            Roles del sistema
                        </h2>
                        <ul className="mt-5 space-y-4">
                            {/* Lista de roles previstos. */}
                            {ROLES.map(({ title, text, icon: Icon }) => (
                                <li key={title} className="flex gap-3">
                                    <Icon
                                        className="mt-0.5 size-5 shrink-0 text-cobalt-600"
                                        aria-hidden="true"
                                    />
                                    <div>
                                        <p className="text-sm font-semibold text-ink">
                                            {title}
                                        </p>
                                        <p className="mt-0.5 text-sm text-slate-600">
                                            {text}
                                        </p>
                                    </div>
                                </li>
                            ))}
                        </ul>
                    </Tarjeta>
                </div>
            </div>
        </DisenoApp>
    );
}
