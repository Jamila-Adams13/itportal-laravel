<?php

// Import the Course model.
use App\Models\Course;

// Import Laravel's Route facade.
use Illuminate\Support\Facades\Route;

// Retrieve all courses and return them as JSON.
Route::get('/courses', function () {
    return response()->json(Course::all());
});