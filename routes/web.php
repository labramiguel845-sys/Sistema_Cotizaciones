<?php

use App\Livewire\CatalogoPublico;
use App\Livewire\CotizacionPage;
use Illuminate\Support\Facades\Route;

Route::get('/', CatalogoPublico::class)->name('home');
Route::get('/cotizacion/detalle', CotizacionPage::class)->name('cotizacion.detalle');
