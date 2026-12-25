{{--
    Avisos globales (esquina superior derecha). Van una sola vez, en `disenos/app`.
    - Éxito: mensaje que el controlador guarda con `redirect()->with('message', ...)`.
    - Error: número de campos que rechazó la FormRequest (`$errors`).
--}}
<div class="pointer-events-none fixed inset-x-4 top-5 z-60 flex flex-col items-end gap-3 sm:left-auto sm:right-5">
    @if (session('message'))
        <x-retroalimentacion.aviso tone="success" title="Operación exitosa">{{ session('message') }}</x-retroalimentacion.aviso>
    @endif

    @if ($errors->any())
        <x-retroalimentacion.aviso tone="error" title="Revisa la información">
            {{ trans_choice('{1} Hay 1 campo por corregir.|[2,*] Hay :count campos por corregir.', count($errors->keys())) }}
        </x-retroalimentacion.aviso>
    @endif
</div>
