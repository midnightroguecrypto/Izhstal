<?php

use Illuminate\Support\Facades\Route;

 
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\VacancyController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\StayInformedController;
use App\Http\Controllers\ScheduleController as PublicScheduleController;  
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\AdminScheduleController;
use App\Http\Controllers\Admin\AdminRequestController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

 
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');

Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');
Route::post('/contacts', [ContactController::class, 'send'])->name('contacts.send');

Route::get('/employees', [EmployeeController::class, 'index'])->name('employees');

Route::get('/history', function () {
    return view('history');
})->name('history');

Route::get('/vacancies', [VacancyController::class, 'index'])->name('vacancies');
Route::post('/vacancies/send-resume', [VacancyController::class, 'sendResume'])->name('vacancies.send');

Route::get('/sport', function () {
    return view('sport');
})->name('sport');

Route::get('/figure-skating', function () {
    return view('figure-skating');
})->name('figure-skating');

Route::get('/venues/{slug}', [VenueController::class, 'show'])->name('venues.show');
Route::get('/stay-informed', [StayInformedController::class, 'index'])->name('stay-informed');

 
Route::get('/schedule', [PublicScheduleController::class, 'index'])->name('schedule');
Route::post('/booking', [ContactController::class, 'sendBooking'])->name('booking.send');

 
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.schedule.index'))->name('dashboard');


     
    Route::get('/schedule', [AdminScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/schedule/slot', [AdminScheduleController::class, 'storeSlot'])->name('schedule.slot.store');
    Route::put('/schedule/slot/{event}', [AdminScheduleController::class, 'updateSlot'])->name('schedule.slot.update');
    Route::delete('/schedule/slot/{event}', [AdminScheduleController::class, 'destroySlot'])->name('schedule.slot.destroy');
    Route::post('/schedule/day/toggle', [AdminScheduleController::class, 'toggleDay'])->name('schedule.day.toggle');
    Route::get('/requests', [AdminRequestController::class, 'index'])->name('requests.index');
    Route::put('/requests/{requestModel}/status', [AdminRequestController::class, 'updateStatus'])->name('requests.status');
    Route::delete('/requests/{requestModel}', [AdminRequestController::class, 'destroy'])->name('requests.destroy');
});
 
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');  