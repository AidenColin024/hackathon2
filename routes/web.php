<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard;
use App\Http\Controllers\student;
use App\Http\Controllers\attendance;
use App\Http\Controllers\grade;
use App\Http\Controllers\course;

Route::get('/', [dashboard::class, 'index'])->name('dashboard');

Route::get('/students',              [student::class, 'index'])->name('students.index');
Route::get('/students/{student}',    [student::class, 'show'])->name('students.show');
Route::post('/students',             [student::class, 'store'])->name('students.store');
Route::delete('/students/{student}', [student::class, 'destroy'])->name('students.destroy');

Route::get('/courses',               [course::class, 'index'])->name('courses.index');
Route::post('/courses',              [course::class, 'store'])->name('courses.store');
Route::delete('/courses/{course}',   [course::class, 'destroy'])->name('courses.destroy');

Route::get('/attendance',            [attendance::class, 'index'])->name('attendance.index');
Route::get('/attendance/create',     [attendance::class, 'create'])->name('attendance.create');
Route::post('/attendance',           [attendance::class, 'store'])->name('attendance.store');
Route::post('/attendance/bulk',      [attendance::class, 'bulkStore'])->name('attendance.bulk');

Route::get('/grades',                [grade::class, 'index'])->name('grades.index');
Route::get('/grades/create',         [grade::class, 'create'])->name('grades.create');
Route::post('/grades',               [grade::class, 'store'])->name('grades.store');
Route::delete('/grades/{grade}',     [grade::class, 'destroy'])->name('grades.destroy');