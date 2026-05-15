<?php

use App\Http\Controllers\Admin\ExportGameSessionsCsvController;
use App\Http\Controllers\WordAudioController;
use App\Livewire\Onboarding;
use App\Livewire\SpellingGame;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — SpellMaster
|--------------------------------------------------------------------------
|
| Phase 0: Setup
| Phase 1: Admin panel — /admin (Filament)
| Phase 2: Public onboarding — / and /play
| Phase 3: Game — /play/{session} (SpellingGame Livewire)
|
*/

// Landing page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Phase 2: Onboarding wizard (nama → kategori → mode → start)
Route::get('/play', Onboarding::class)->name('onboarding');

// Phase 3: Spelling game (created session redirects here)
Route::get('/play/{session}', SpellingGame::class)->name('game.play');
Route::get('/audio/words/{word}', WordAudioController::class)->name('audio.words.show');

Route::middleware('auth')->group(function (): void {
    Route::get('/admin/exports/game-sessions.csv', ExportGameSessionsCsvController::class)
        ->name('admin.game-sessions.export');
});
