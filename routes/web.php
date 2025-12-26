<?php

use App\Http\Controllers\ReporteController;
use App\Livewire\CatalogoPublico;
use App\Livewire\CotizacionPage;
use Illuminate\Support\Facades\Route;

Route::get('/', CatalogoPublico::class)->name('home');
Route::get('/cotizacion/detalle', CotizacionPage::class)->name('cotizacion.detalle');
Route::get('/reporte-gerencial', [ReporteController::class, 'descargar'])->name('reporte.pdf');
