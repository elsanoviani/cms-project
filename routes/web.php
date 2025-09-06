<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/', function() {
    return redirect()->route('admin.content-types.index');
});

// Admin area (session auth + middleware role)
Route::middleware(['auth','role:Admin,Editor'])->prefix('admin')->name('admin.')->group(function () {
    // Content types (CRUD)
    Route::resource('content-types', \App\Http\Controllers\Web\ContentTypeController::class);

    // Fields (nested)
    Route::post('content-types/{content_type}/fields', [\App\Http\Controllers\Web\FieldController::class,'store'])
        ->name('content-types.fields.store');
    Route::delete('content-types/{content_type}/fields/{field}', [\App\Http\Controllers\Web\FieldController::class,'destroy'])
        ->name('content-types.fields.destroy');

    // Entries nested resource
    Route::resource('content-types.entries', \App\Http\Controllers\Web\EntryController::class);
    
    // Upload (AJAX)
    Route::post('upload', [\App\Http\Controllers\Admin\UploadController::class,'upload'])->name('upload');

});