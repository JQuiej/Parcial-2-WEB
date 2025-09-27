<?php

// routes/web.php
use App\Http\Controllers\ProductController;

Route::resource('products', ProductController::class);

// Ruta para la página principal
Route::get('/', function () {
    return redirect()->route('products.index');
});

// ... dentro de routes/web.php
Route::get('products/export/excel', [ProductController::class, 'exportExcel'])->name('products.export.excel');

Route::get('products/export/pdf', [ProductController::class, 'exportPdf'])->name('products.export.pdf');
