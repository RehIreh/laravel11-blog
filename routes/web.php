<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;




Route::get('/', function () {
    return view('home', ['title' => 'Home page']);
});

Route::get('/about', function () {
    return view('about', ['name' => 'Ireh','title' => 'Blog']);
});

Route::get('/posts', function () {
    return view('posts',['title' => 'Blog','posts'=> Post::filter(request(['search','category','author']))->latest()->simplePaginate(6)->withQueryString()]);
});

Route::get('/contact', function () {
    return view('contact',['title' => 'Contact']);
});

Route::get('/posts/{post:slug}', function (Post $post) {
    return view('post',['title' => 'Single Post','post' => $post]); 
});

Route::get('/authors/{user:username}', function (User $user) {
    return view('posts',['title' => count( $user->posts) . ' Articles by ' . $user->name,'posts' =>  $user->posts]); 
});

Route::get('/category/{category:slug}', function (Category $category) {
    return view('posts',['title' => 'Category' . $category->name,'posts' =>  $category->posts]); 
});
