<?php

use App\Http\Controllers\AgentChatController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupervisorController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Agent chat management (prefix adds /agent/... URLs; name prefix adds agent....)
    Route::prefix('agent')->name('agent.')->group(function () {
        Route::get('/chats/{chat}', [AgentChatController::class, 'show'])->name('chat.show');
        Route::post('/chats/{chat}/accept', [AgentChatController::class, 'accept'])->name('chat.accept');
        Route::post('/chats/{chat}/messages', [AgentChatController::class, 'send'])->name('chat.send');
        Route::get('/chats/{chat}/poll', [AgentChatController::class, 'poll'])->name('chat.poll');
        Route::post('/chats/{chat}/close', [AgentChatController::class, 'close'])->name('chat.close');
        Route::post('/offline/{chat}/replied', [AgentChatController::class, 'markReplied'])->name('offline.replied');
    });

    // Supervisor desk management
    Route::prefix('supervisor')->name('supervisor.')->group(function () {
        Route::get('/desks', [SupervisorController::class, 'desks'])->name('desks');
        Route::post('/desks/{desk}/agents', [SupervisorController::class, 'assignAgent'])->name('desks.assign');
        Route::delete('/desks/{desk}/agents/{user}', [SupervisorController::class, 'removeAgent'])->name('desks.remove');
    });
});

// Customer chat – no authentication required
Route::get('/chat', [CustomerChatController::class, 'show'])->name('chat.show');
Route::post('/chat/start', [CustomerChatController::class, 'start'])->name('chat.start');
Route::post('/chat/{chat}/messages', [CustomerChatController::class, 'send'])->name('chat.send');
Route::get('/chat/{chat}/poll', [CustomerChatController::class, 'poll'])->name('chat.poll');
Route::post('/chat/{chat}/leave-message', [CustomerChatController::class, 'leaveMessage'])->name('chat.leave');
Route::post('/chat/{chat}/end', [CustomerChatController::class, 'end'])->name('chat.end');
