<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TechnologyController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('landing.index');
});

// Authentication Routes
require __DIR__.'/auth.php';

// Public Portfolio Routes
Route::get('/@{username}', [PortfolioController::class, 'show'])->name('portfolio.show');
Route::get('/portfolio/search', [PortfolioController::class, 'search'])->name('portfolio.search');
Route::post('/projects/{project}/like', [PortfolioController::class, 'like'])->name('projects.like');
Route::post('/projects/{project}/bookmark', [PortfolioController::class, 'bookmark'])->name('projects.bookmark');

// Dashboard Routes
Route::prefix('dashboard')->name('dashboard.')->middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard.index');
    })->name('index');

    Route::get('/portfolio', function () {
        return view('dashboard.portfolio');
    })->name('portfolio');

    // Project Routes
    Route::prefix('projects')->name('projects.')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/', [ProjectController::class, 'store'])->name('store');
        Route::get('/{project}', [ProjectController::class, 'show'])->name('show');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::put('/{project}', [ProjectController::class, 'update'])->name('update');
        Route::delete('/{project}', [ProjectController::class, 'destroy'])->name('destroy');
        Route::post('/{project}/duplicate', [ProjectController::class, 'duplicate'])->name('duplicate');
        Route::post('/{project}/toggle-status', [ProjectController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('/{project}/toggle-featured', [ProjectController::class, 'toggleFeatured'])->name('toggle-featured');
    });

    // Category Routes
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    // Technology Routes
    Route::prefix('technologies')->name('technologies.')->group(function () {
        Route::get('/', [TechnologyController::class, 'index'])->name('index');
        Route::post('/', [TechnologyController::class, 'store'])->name('store');
        Route::put('/{technology}', [TechnologyController::class, 'update'])->name('update');
        Route::delete('/{technology}', [TechnologyController::class, 'destroy'])->name('destroy');
    });

    Route::get('/blog', function () {
        return view('dashboard.blog');
    })->name('blog');

    Route::get('/blog/create', function () {
        return view('dashboard.blog-create');
    })->name('blog.create');

    Route::get('/marketplace', function () {
        return view('dashboard.marketplace');
    })->name('marketplace');

    Route::get('/marketplace/upload', function () {
        return view('dashboard.marketplace-upload');
    })->name('marketplace.upload');

    Route::get('/community', function () {
        return view('dashboard.community');
    })->name('community');

    Route::get('/messages', function () {
        return view('dashboard.messages');
    })->name('messages');

    Route::get('/notifications', function () {
        return view('dashboard.notifications');
    })->name('notifications');

    Route::get('/analytics', function () {
        return view('dashboard.analytics');
    })->name('analytics');

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', function () {
            return view('dashboard.settings');
        })->name('index');

        Route::get('/profile', function () {
            return view('dashboard.settings-profile');
        })->name('profile');

        Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/avatar', [UserController::class, 'uploadAvatar'])->name('avatar.upload');
        Route::post('/profile/banner', [UserController::class, 'uploadBanner'])->name('banner.upload');

        Route::get('/billing', function () {
            return view('dashboard.settings-billing');
        })->name('billing');

        Route::get('/appearance', function () {
            return view('dashboard.settings-appearance');
        })->name('appearance');
    });

    Route::get('/support', function () {
        return view('dashboard.support');
    })->name('support');
});
