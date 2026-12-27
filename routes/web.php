<?php

use App\Http\Controllers\{
    LoginController,
    LogoutController,
    MediaController,
    NewPasswordController,
    PasswordResetLinkController,
    RegistrationController,
    ProfileController,
    JsonLoader,
    SettingsController,
    UploadMediaController,
    RelationshipController,
    CalendarController,
    AddEventController,
    EventController,
    MarkerSaveController,
};
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
Route::view('/', 'layouts.moyage')->name('moyage');
Route::get('/events', [EventController::class, 'index'])->name('local.events');

/*
|--------------------------------------------------------------------------
| Authentication (Guest)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', fn() => view('layouts.authentification', ['mode' => 'login']))->name('login');
    Route::get('/regist', fn() => view('layouts.authentification', ['mode' => 'regist']))->name('registration');

    Route::post('/login', LoginController::class)->name('login.attempt');
    Route::post('/registration', RegistrationController::class)->name('register.attempt');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Email Verification Logic
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $user = $request->user();
        if (! hash_equals((string) $request->route('id'), (string) $user->getKey())) {
            abort(403, 'User ID mismatch.');
        }
        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }
        return redirect()->route('moyage')->with('status', 'E-Mail erfolgreich verifiziert!');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('status', 'Ein neuer Verifizierungslink wurde gesendet!');
    })->middleware('throttle:6,1')->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', LogoutController::class)->name('logout');
    Route::get('/dashboard', fn() => view('dashboard'))->middleware('verified')->name('dashboard');
    Route::get('/calendar', [CalendarController::class, 'index'])->middleware('verified')->name('calendar');

    Route::post('/add-event', [AddEventController::class, 'store'])->name('add-event.attempt');

    Route::get('/email/verify', function () {
        return redirect()->route('moyage')->with('verify_warning', 'Bitte bestätige erst deine E-Mail.');
    })->name('verification.notice');

    /*
    |--------------------------------------------------------------------------
    | Profile & Settings (Protected by Verified)
    |--------------------------------------------------------------------------
    */
    Route::middleware('verified')->group(function () {
        Route::get('/settings/{mode?}', [SettingsController::class, 'edit'])->name('profile.settings');
        Route::post('/settings/{mode?}', [UploadMediaController::class, 'update'])->name('profile.update');

        Route::get('/media/history/{userId}/{type}/{filename}', [MediaController::class, 'history'])
            ->name('media.history')
            ->where('filename', '.*');

        Route::get('/media/user/{user}/{file}', [MediaController::class, 'user'])
            ->name('media.user')
            ->where('file', '.*');

        Route::get('/media/current/{user}/{type}', [MediaController::class, 'current'])
            ->name('media.current');

        Route::get('/media/post/{filename}', [MediaController::class, 'post'])
            ->name('media.post');

        // Marker-Bilder (privat, nur der Besitzer)
        Route::get('/media/marker/{userId}/{filename}', [MediaController::class, 'marker'])
            ->name('media.marker.web')
            ->where('userId', '[0-9]+')
            ->where('filename', '[^/]+');

        Route::post('/posts/store', [UploadMediaController::class, 'storePost'])->name('posts.store');

        Route::post('/relationship/update', [RelationshipController::class, 'update'])->name('relationship.update');

        Route::post('/markers/{marker}/save', [MarkerSaveController::class, 'toggle'])->name('markers.save');
    });

    Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');
});

/*
|--------------------------------------------------------------------------
| Global Media & Data (Web-Oberfläche)
|--------------------------------------------------------------------------
*/
Route::get('/media/default/{file}', [MediaController::class, 'default'])->name('media.default');

Route::get('/json/regions/germany/germany/{id}', [JsonLoader::class, 'getGermanyRegion'])
    ->where('id', '[a-zA-Z0-9_.-]+');

Route::get('/json/regions/germany/{name}', [JsonLoader::class, 'getMap'])
    ->where('name', '.*');

Route::get('/meine-marker', [EventController::class, 'index'])
    ->name('markers.list');
