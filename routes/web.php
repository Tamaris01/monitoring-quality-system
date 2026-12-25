
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\LqcController;
use App\Http\Controllers\QcaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Master\LineController;
use App\Http\Controllers\Master\ModelController;
use App\Http\Controllers\Master\SeriesController;
use App\Http\Controllers\Master\ShiftController;
use App\Http\Controllers\Master\AreaController;
use App\Http\Controllers\Master\StationController;
use App\Http\Controllers\Master\CategoryController;
use App\Http\Controllers\Master\CriteriaController;
use App\Http\Controllers\Master\NgDescriptionController;
use App\Http\Controllers\Master\InspectionTypeController;

use App\Http\Middleware\SetLocale;


/*
|--------------------------------------------------------------------------
| Language Switch
|--------------------------------------------------------------------------
*/

Route::post('/language', function (Request $request) {

    $validated = $request->validate([
        'locale' => ['required', 'in:id,en,zh_CN'],
    ]);

    session(['locale' => $validated['locale']]);

    return redirect()->back();
})->name('language.switch');


/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
*/

Route::middleware(SetLocale::class)->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Guest Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('guest')->group(function () {

        // Login Page
        Route::get('/', [AuthController::class, 'showLogin'])
            ->name('login');

        // Login Process
        Route::post('/login', [AuthController::class, 'login'])
            ->name('login.process');
    });


    /*
    |--------------------------------------------------------------------------
    | Authenticated Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Master Data
        |--------------------------------------------------------------------------
        */

        // Main Master Data Page
        Route::get('/master', function () {
            return redirect()->route('master.lines.index');
        })->name('master.index');


        // Master Data Resources
        Route::prefix('master')
            ->name('master.')
            ->group(function () {

                Route::resource('lines', LineController::class);

                Route::resource('models', ModelController::class);

                Route::resource('series', SeriesController::class);

                Route::resource('shifts', ShiftController::class);

                Route::resource('areas', AreaController::class);

                Route::resource('stations', StationController::class);

                Route::resource('categories', CategoryController::class);

                Route::resource('criterias', CriteriaController::class);

                Route::resource('ng-descriptions', NgDescriptionController::class);

                Route::resource('inspection-types', InspectionTypeController::class);
            });


        /*
        |--------------------------------------------------------------------------
        | Production
        |--------------------------------------------------------------------------
        */

        Route::resource('productions', ProductionController::class);


        /*
        |--------------------------------------------------------------------------
        | LQC
        |--------------------------------------------------------------------------
        */

        Route::resource('lqc', LqcController::class);


        /*
        |--------------------------------------------------------------------------
        | QCA
        |--------------------------------------------------------------------------
        */

        Route::resource('qca', QcaController::class);


        /*
        |--------------------------------------------------------------------------
        | User Management
        |--------------------------------------------------------------------------
        */

        Route::resource('users', UserController::class);


        /*
        |--------------------------------------------------------------------------
        | Profile
        |--------------------------------------------------------------------------
        */

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');


        /*
        |--------------------------------------------------------------------------
        | Logout
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });
});
