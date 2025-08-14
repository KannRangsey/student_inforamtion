<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Categories;
use App\Http\Controllers\Students;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\NationalityController;
use App\Http\Controllers\StudenttypeController;
use App\Http\Controllers\StudentListController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\TimeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ScoreController;
Route::get('/', function () {
    return view('auth.login');
});
Route::get('/logout', function () {
    Auth::logout();
    return redirect('/');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
//Categories
Route::resource('categories', Categories::class)->except('show');
//Studnts
Route::resource('students', Students::class)->except('show');
// Route::put('/students', [Students::class, 'update'])->name('students.update');
Route::post('/students', [Students::class, 'store'])->name('students.store');

//Academic Year
Route::resource('academicyear', AcademicYearController::class)->except('show');
//programs
Route::resource('programs', ProgramController::class)->except('show');
//Nationalities
Route::resource('nationality', NationalityController::class)->except('show');
//Studenttypes
Route::resource('studenttypes', StudenttypeController::class)->except('show');
//Studentlist
Route::resource('studentlist', StudentListController::class)->except('show');
Route::get('/studentlist', [StudentListController::class, 'index'])->name('studentlist.index');
Route::get('/studentlist/pdf', [StudentListController::class, 'exportPDF'])->name('studentlist.pdf');
Route::get('/studentlist/excel', [StudentListController::class, 'exportExcel'])->name('studentlist.excel');

//Attendance
Route::resource('attendances', AttendanceController::class)->except('show');
Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
Route::get('/exportExcel', [AttendanceController::class, 'exportExcel'])->name('attendances.exportExcel');
Route::get('/exportPDF', [AttendanceController::class, 'exportPDF'])->name('attendances.exportPDF');
//Times
Route::resource('Times', TimeController::class)->except('show');
//books
Route::resource('books', BookController::class)->except(['show', 'create', 'edit']);
//teachers
Route::resource('teachers', TeacherController::class)->except('show');
// Score routes
Route::get('/scores', [ScoreController::class, 'index'])->name('scores.index');
Route::post('/scores/store', [ScoreController::class, 'storeScores'])->name('scores.storeScores');
// Show edit form
Route::get('/scores/{studentId}/{academicYearId}/edit', [ScoreController::class, 'editScores'])->name('scores.editScores');
// Submit edit form
Route::put('/scores/{studentId}/update/{academicYearId}', [ScoreController::class, 'updateScores'])->name('scores.update');

// Delete score
Route::delete('/scores/{studentId}/{academicYearId}', [ScoreController::class, 'deleteScores'])->name('scores.deleteScores');
// Show result
Route::get('/results', [ScoreController::class, 'showResult'])->name('scores.result');

// Export PDF
Route::get('/export-pdf', [ScoreController::class, 'exportPdf'])->name('scores.exportPdf');
