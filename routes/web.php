<?php
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::group([
], function () {

    Route::get('/', [DashboardController::class, 'home'])->name('admin.home');

    Route::get('/articles', [ArticleController::class, 'articles'])->name('admin.articles');

    Route::get('/articles/create', [ArticleController::class, 'create'])->name('admin.articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('admin.articles.store');

    Route::get('/articles/{article}', [ArticleController::class, 'edit'])->name('admin.articles.edit');
    Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('admin.articles.update');

    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('admin.articles.destroy');
});


Route::get('/blog',[BlogController::class,'index'])->name('blog.index');
Route::get('/blog/{id}',[BlogController::class,'index'])->name('blog.index');
Route::post('/comment/{id}', [BlogController::class, 'AddComment'])->name('comment.store');
Route::get('/post/{id}', [BlogController::class, 'ViewPost'])->name('post');
