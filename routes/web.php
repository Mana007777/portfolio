<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home');
Route::view('/about', 'pages.about');
Route::view('/skills', 'pages.skills');
Route::view('/projects', 'pages.projects');
