<x-filament-widgets::widget class="fi-account-widget">
    <x-filament::section>
        <x-filament::icon
            icon="heroicon-o-document-chart-bar"
            class="h-8 w-8"
        />

        <div class="fi-account-widget-main">
            <h2 class="fi-account-widget-heading">
                Reporte Gerencial PDF
            </h2>

            <p class="fi-account-widget-user-name">
                Resumen detallado de operaciones y ganancias.
            </p>
        </div>


            <x-filament::button
                href="{{ route('reporte.pdf') }}"
                tag="a"
                target="_blank"
                icon="heroicon-m-arrow-down-tray"
                size="sm"
                color="primary"
            >
                Descargar PDF
            </x-filament::button>
        </form>
    </x-filament::section>
</x-filament-widgets::widget>