<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

//Route::view(uri: "/", view: "index");

//Route::view(uri: "/second", view: "second");

Route::view(uri: "/register", view: "register");

Route::view(uri: "/profile", view: "profile");

Route::view(uri: "/about", view: "about");