<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title' => 'Homepage']);
});

Route::get('/about', function () {
    return view('about', ['title' => 'Aboutpage']);
});

Route::get('/posts', function () {
    return view('posts', ['title' => 'Blogpage']);
});

Route::get('/contact', function () {
    return view('contact', ['title' => 'Contactpage']);
});
