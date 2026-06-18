<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title' => 'Home Page']);
});

Route::get('/posts', function () {

    $posts = [
        [
            'title'     => 'Judul Artikel 1',
            'author'    => 'Muhammad Raditiya Akmal',
            'body'      => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Magnam placeat 
                            veniam recusandae omnis sed sit accusamus delectus, culpa consequuntur?
                            Quisquam doloribus porro at magni aliquid eius! Commodi vitae id ratione?'
        ],

        [
            'title'     => 'Judul Artikel 2',
            'author'    => 'Elcino Tazzayo',
            'body'      => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Possimus adipisci tenetur sed distinctio accusantium, tempore culpa exercitationem! In inventore libero impedit delectus, culpa expedita, ullam doloremque illo sed dignissimos animi.'
        ]
    ];

    return view('posts', ['title' => 'Blog', 'posts' => $posts]);
});

Route::get('/about', function () {
    return view('about', ['title' => 'About']);
});

Route::get('/contact', function () {
    return view('contact', ['title' => 'Contact Us']);
});