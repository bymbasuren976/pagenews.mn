<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/article/{slug}', [ArticleController::class, 'show'])->name('article.show');
Route::post('/article/{slug}/comment', [ArticleController::class, 'storeComment'])->name('article.comment');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/tag/{slug}', [App\Http\Controllers\TagController::class, 'show'])->name('tag.show');

// Custom Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Redirect /admin to dashboard or login
    Route::get('/', function () {
        if (Auth::check() && Auth::user()->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('admin.login');
    });
    
    // Login routes (guest only)
    Route::get('/login', [App\Http\Controllers\Admin\AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [App\Http\Controllers\Admin\AdminController::class, 'login'])->name('login.post');
    
    // Protected admin routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [App\Http\Controllers\Admin\AdminController::class, 'logout'])->name('logout');
        
        // Article CRUD routes
        Route::resource('articles', App\Http\Controllers\Admin\ArticleAdminController::class);
        
        // Comment management routes
        Route::get('comments', [App\Http\Controllers\Admin\CommentAdminController::class, 'index'])->name('comments.index');
        Route::patch('comments/{comment}/toggle', [App\Http\Controllers\Admin\CommentAdminController::class, 'toggleApproval'])->name('comments.toggle');
        Route::delete('comments/{comment}', [App\Http\Controllers\Admin\CommentAdminController::class, 'destroy'])->name('comments.destroy');
        
        // Category CRUD routes
        Route::resource('categories', App\Http\Controllers\Admin\CategoryAdminController::class);
        Route::post('categories/reorder', [App\Http\Controllers\Admin\CategoryAdminController::class, 'reorder'])->name('categories.reorder');
        
        // Tag CRUD routes
        Route::resource('tags', App\Http\Controllers\Admin\TagAdminController::class);
        
        // Role CRUD routes
        Route::resource('roles', App\Http\Controllers\Admin\RoleAdminController::class);
        Route::get('roles/{role}/permissions', [App\Http\Controllers\Admin\RolePermissionController::class, 'edit'])->name('roles.permissions');
        Route::put('roles/{role}/permissions', [App\Http\Controllers\Admin\RolePermissionController::class, 'update'])->name('roles.permissions.update');
        
        // User CRUD routes
        Route::resource('users', App\Http\Controllers\Admin\UserAdminController::class);
    });
});

// Voyager Admin Routes
Route::group(['prefix' => 'admin1'], function () {
    Voyager::routes();
});
