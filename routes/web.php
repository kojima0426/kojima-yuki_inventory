<?php

use Illuminate\Support\Facades\Route;

// トップページからログイン画面へ
Route::redirect('/', '/login')->name('root');

// ログイン・ユーザー登録・ログアウト
Auth::routes();

Route::middleware('auth')->group(function () {

    // 初期ホーム画面を表示
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    // ダッシュボードを表示
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])
        ->name('dashboard');


    //商品の一覧・詳細・登録・編集・削除
    Route::resource('items', App\Http\Controllers\ItemController::class);

    // 全商品の入出庫履歴を表示
    Route::resource('movements', App\Http\Controllers\StockMovementController::class)
        ->only(['index'])
            ->names(['index' => 'stock-movements.index']);

    // 選んだ商品の入出庫登録画面を表示・登録内容を保存
    Route::resource('items.movements', App\Http\Controllers\StockMovementController::class)
        ->only(['create', 'store'])
            ->names([
            'create' => 'stock-movements.create',
            'store' => 'stock-movements.store',]);

    // カテゴリの一覧・登録・編集・削除
    Route::resource('categories', App\Http\Controllers\CategoryController::class)->except(['show']);

    // 仕入先の一覧・登録・編集・削除
    Route::resource('suppliers', App\Http\Controllers\SupplierController::class)->except(['show']);


});
