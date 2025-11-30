<?php

use App\Models\Service;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');


Route::get('/about-us', function () {
    return view('about');
})->name('about');


Route::get('/contact-us', function () {
    return view('contact');
})->name('contact');


Route::get('/services', function () {
    return view('services');
})->name('services.index');


Route::get('/service/{slug}', function ($slug) {
    $service = Service::where('slug', $slug)->firstOrFail();

    return view('single-service', compact('service'));
})->name('service.show');


Route::get('/get-a-quote', function () {
    return view('book');
})->name('book');

Route::get('/terms-and-conditions', function () {
    return view('terms-conditions');
})->name('terms');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy');