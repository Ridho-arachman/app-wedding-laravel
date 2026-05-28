<?php

// use App\Http\Controllers\InvoiceController;

use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\PackageController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

Route::view("/", "home")->name("home");
Route::view("/about", "about")->name("about");

Route::view('/contact', 'contact')->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');

Route::get('/order', [OrderController::class, 'index'])->name('order.index');
Route::post('/order', [OrderController::class, 'submit'])->name('order.submit');

// Halaman packages (opsional)
Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{code}', [PackageController::class, 'show'])->name('packages.show');

Route::prefix("midtrans")
    ->name("midtrans.")
    ->group(function () {
        Route::get("/pay/{order}", [MidtransController::class, "pay"])->name(
            "pay",
        );
        Route::get("/finish", [MidtransController::class, "finish"])->name(
            "finish",
        );
        Route::post("/notification", [
            MidtransController::class,
            "notification",
        ])
            ->name("notification")
            ->withoutMiddleware([VerifyCsrfToken::class]);
    });

Route::middleware(["auth"])
    ->prefix("admin/reports")
    ->name("admin.reports.")
    ->group(function () {
        Route::get("excel", [
            App\Http\Controllers\ReportController::class,
            "exportExcel",
        ])->name("excel");
        Route::get("pdf", [
            App\Http\Controllers\ReportController::class,
            "exportPdf",
        ])->name("pdf");
    });

Route::get("/admin/invoice/{payment}", [
    InvoiceController::class,
    "generate",
])->name("admin.invoice");
// Route::get("/invoice/{order}", [InvoiceController::class, "download"])->name(
//     "invoice.pdf",
// );
