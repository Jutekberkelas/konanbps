<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use App\Livewire\Pengguna\KelolaPengguna;
use App\Livewire\Dokumen\Penandatanganan;
use App\Livewire\Dokumen\Buatdokumen;
use App\Livewire\Dokumen\Kelolatemplate;
use App\Livewire\Dokumen\Cetakdokumen;
use App\Livewire\Dokumen\Dipa;
use App\Livewire\Dokumen\SuratPesananCrud;

use Laravel\Fortify\Features;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');

    Route::get('kelola-pengguna', KelolaPengguna::class)->name('kelola-pengguna');
    Route::get('penandatanganan', Penandatanganan::class)->name('penandatanganan');
    Route::get('buat-dokumen', Buatdokumen::class)->name('buat-dokumen');
    Route::get('kelola-template', Kelolatemplate::class)->name('kelola-template');
    Route::get('cetak-dokumen', Cetakdokumen::class)->name('cetak-dokumen');
    Route::get('dipa', Dipa::class)->name('dipa');

});
