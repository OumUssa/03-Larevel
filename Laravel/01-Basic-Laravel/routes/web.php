<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $html="<h1>Contact To Page</h1>
        <div>
            <a href='" . route('contact.index') ."' >Contact</a>
            <a href='" . route('contact.create') ."' >Contact Create</a>
        </div>";

    return $html;
});

Route::get('/contact',function(){
    return "<h1>ALL contact</h1>";
})->name('contact.index');

Route::get('/contact/create',function(){
    return "<h1>Add New contact</h1>";
})->name('contact.create');

ROute::get('/contact/{id}',function($id){
    return "<h1>Contact with id $id</h1>";
});