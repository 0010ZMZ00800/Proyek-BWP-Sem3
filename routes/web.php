<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SewaController;
use App\Http\Controllers\TipeKonsolController;
use App\Http\Controllers\KonsolController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;

// ===== Login (belum login) =====
Route::get("/login", [AuthController::class, "login"])->name("login");
Route::post("/login", [AuthController::class, "authenticate"]);

// ===== Harus login dulu (admin dan kasir) =====
Route::middleware("auth")->group(function () {
    Route::post("/logout", [AuthController::class, "logout"]);

    // Dashboard
    Route::get("/", [DashboardController::class, "index"]);
    Route::get("/dashboard/konsol", [DashboardController::class, "konsol"]); // dipanggil Ajax

    // Master pelanggan
    Route::get("/pelanggan", [PelangganController::class, "index"]);
    Route::get("/pelanggan/create", [PelangganController::class, "create"]);
    Route::post("/pelanggan/store", [PelangganController::class, "store"]);
    Route::post("/pelanggan/ajax", [PelangganController::class, "storeAjax"]); // dipanggil Ajax
    Route::get("/pelanggan/edit/{id}", [PelangganController::class, "edit"]);
    Route::put("/pelanggan/{id}", [PelangganController::class, "update"]);
    Route::delete("/pelanggan/{id}", [PelangganController::class, "destroy"]);

    // Transaksi sewa
    Route::get("/sewa", [SewaController::class, "index"]);
    Route::get("/sewa/create", [SewaController::class, "create"]);
    Route::post("/sewa/store", [SewaController::class, "store"]);
    Route::get("/sewa/{id}", [SewaController::class, "show"]);
    Route::get("/sewa/{id}/nota", [SewaController::class, "nota"]);
    Route::post("/sewa/{id}/bayar", [SewaController::class, "bayar"]);
    Route::post("/sewa/{id}/batal", [SewaController::class, "batal"]);

    // ===== Khusus admin (middleware buatan sendiri: CekRole) =====
    Route::middleware("role:admin")->group(function () {
        Route::get("/tipe-konsol", [TipeKonsolController::class, "index"]);
        Route::get("/tipe-konsol/create", [TipeKonsolController::class, "create"]);
        Route::post("/tipe-konsol/store", [TipeKonsolController::class, "store"]);
        Route::get("/tipe-konsol/edit/{id}", [TipeKonsolController::class, "edit"]);
        Route::put("/tipe-konsol/{id}", [TipeKonsolController::class, "update"]);
        Route::delete("/tipe-konsol/{id}", [TipeKonsolController::class, "destroy"]);

        Route::get("/konsol", [KonsolController::class, "index"]);
        Route::get("/konsol/create", [KonsolController::class, "create"]);
        Route::post("/konsol/store", [KonsolController::class, "store"]);
        Route::get("/konsol/edit/{id}", [KonsolController::class, "edit"]);
        Route::put("/konsol/{id}", [KonsolController::class, "update"]);
        Route::delete("/konsol/{id}", [KonsolController::class, "destroy"]);

        Route::get("/game", [GameController::class, "index"]);
        Route::get("/game/create", [GameController::class, "create"]);
        Route::post("/game/store", [GameController::class, "store"]);
        Route::get("/game/edit/{id}", [GameController::class, "edit"]);
        Route::put("/game/{id}", [GameController::class, "update"]);
        Route::delete("/game/{id}", [GameController::class, "destroy"]);

        Route::get("/user", [UserController::class, "index"]);
        Route::get("/user/create", [UserController::class, "create"]);
        Route::post("/user/store", [UserController::class, "store"]);
        Route::get("/user/edit/{id}", [UserController::class, "edit"]);
        Route::put("/user/{id}", [UserController::class, "update"]);
        Route::delete("/user/{id}", [UserController::class, "destroy"]);

        // Laporan
        Route::get("/laporan", [LaporanController::class, "index"]);
        Route::get("/laporan/excel", [LaporanController::class, "excel"]);
    });
});
