<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class BotonReporteWidget extends Widget
{
    protected string $view = 'filament.widgets.boton-reporte-widget';
    protected static ?int $sort = -2;
    
    protected int | string | array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];
}
