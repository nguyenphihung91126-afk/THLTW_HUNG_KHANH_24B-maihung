<?php

use App\Http\Controllers\Api\CategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('categories')->controller(CategoryController::class)->group(function () {
    Route::get('/', 'index');                        // danh sách + phân trang
    Route::get('/slug/{slug}', 'showBySlug');        // lấy 1 theo slug
    Route::get('/{id}', 'showById')->whereNumber('id'); // lấy 1 theo id
    Route::post('/', 'store');                       // thêm mới
    Route::put('/{id}', 'update')->whereNumber('id');   // cập nhật
    Route::patch('/{id}', 'update')->whereNumber('id'); // cập nhật một phần
    Route::delete('/{id}', 'destroy')->whereNumber('id'); // xóa
});
