<?php

use Illuminate\Support\Facades\Route;

function getUsers(){
    return (
        [
        1=>['name' => 'Sythe', 'city'=>'Bhopal'],
        2=>['name' => 'Timus', 'city'=>'Bhopal'],
        3=>['name' => 'DarkEye', 'city'=>'Kolkata'],
        4=>['name' => 'Sam', 'city'=>'Pune'],
        ]
    );
}

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

// Route::get('/', function () {
//     return view('web.home');
// })->name('home');

// Route::get('/about', function () {
//     return view('web.about');
// })->name('about');

// Route::get('/posts', function () {
//     return view('web.posts');
// })->name('posts');

// Route::get('/test', function () {
//     return view('web.test');
// })->name('test');

Route::get('/', function () {
    return view('users.home');
})->name('home');

Route::get('/users', function () {
    // $name = 'Syhte';
    $names= getUsers();
    return view('users.users', ['user'=>$names, 'city'=>'Bhopal']);
    // return view('users.users')
    //         ->with('user', $name)
    //         ->with('city', '<script>alert("Bhopal")</script>');

    // return view('users.users')->withUser($name)->withCity('<script>alert("Bhopal")</script>');

})->name('users');

Route::get('/user/{id}', function ($id) {
    $names= getUsers();
    abort_if(!isset($names[$id]), 404);

    $user = $names[$id];
    return view('users.user', ['id'=>$user]);
})->name('view.user');

// Route::get('/post-page', function () {
//     return view('post');
//     // return "<h1>Our Post</h1>";
// })->name('post');

// Route::get('/post/{id?}/comment/{commentid?}', function (string $id = null, string $commentid = null) {
//     if($id && $commentid) {
//         return '<h1>Post ID: '. $id .'</h1><h2>'. $commentid .'</h2>';
//     } else if($id) {
//         return '<h1>Post ID: '. $id .'</h1><h2>No CommentId found</h2>';
//     } else {
//         return '<h1>No ID and CommentId Found</h1>';    
//     }
// })->whereNumber('id')->where('commentid', '[0-9]+');


// Route::get('/test', function () {
//     return view('about');
// })->name('about');

// Route::redirect('/about', '/test', 301);

// Route::prefix('page')->group(function(){
    
//     Route::get('/post', function () {
//     return "<h1>Our Post</h1>";
//     })->name('post');
    
//     Route::get('/about', function () {
//     return "<h1>Our About</h1>";
//     })->name('about');

//     Route::get('/gallery', function () {
//     return "<h1>Our Gallery</h1>";
//     })->name('gallery');
  
// });

Route::fallback(function(){
    return "<h1>Page Not Found!</h1>";
});