<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ContentTypeController;
use App\Http\Controllers\Admin\FieldController;
use App\Http\Controllers\Admin\EntryController;
use App\Http\Controllers\PublicApiController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post('/login', [AuthController::class, 'login']);

// Admin API (harus login & role Admin/Editor)
Route::middleware(['auth:sanctum','role:Admin,Editor'])->group(function () {
    Route::apiResource('admin/content-types', ContentTypeController::class);
    Route::post('admin/content-types/{contentType}/fields', [FieldController::class,'store']);
    Route::delete('admin/content-types/{contentType}/fields/{field}', [FieldController::class,'destroy']);

    Route::get('admin/content-types/{contentType}/entries', [EntryController::class,'index']);
    Route::post('admin/content-types/{contentType}/entries', [EntryController::class,'store']);
    Route::get('admin/content-types/{contentType}/entries/{entry}', [EntryController::class,'show']);
    Route::put('admin/content-types/{contentType}/entries/{entry}', [EntryController::class,'update']);
    Route::delete('admin/content-types/{contentType}/entries/{entry}', [EntryController::class,'destroy']);
    Route::post('admin/content-types/{contentType}/entries/{entry}/rollback/{version}', [EntryController::class,'rollback']);
    Route::post('admin/upload', [UploadController::class,'upload']);
});

// Public API (tanpa login)
Route::get('content/{typeSlug}', [PublicApiController::class,'list']);
Route::get('content/{typeSlug}/{slug}', [PublicApiController::class,'detail']);

Route::get('/health', function() {
    try {
        \DB::select('SELECT 1');
        return ['status'=>'ok'];
    } catch (\Throwable $e) {
        return response()->json(['status'=>'error','message'=>$e->getMessage()], 500);
    }
});

