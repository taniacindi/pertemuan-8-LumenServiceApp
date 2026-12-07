<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
*/

$router->get('/', function () {
    return response()->json([
        'service_name' => 'PHP Service App',
        'status' => 'Running'
    ]);
});

$router->get('/hello-lumen', function () {
    return '<h1>Lumen</h1><p>Hi good developer, thank for using Lumen</p>';
});

$router->get('/hello-lumen/{name}', function ($name) {
    return "<h1>Lumen</h1><p>Hi <b>" . $name . "</b>, thank for using Lumen</p>";
});

$router->get('/scores', ['middleware' => 'login', function () {
    return "<h1>Selamat</h1><p>Nilai anda 100</p>";
}]);

$users = [
    [
        'id' => 1,
        'name' => 'Sumatrana',
        'email' => 'sumatrana@gmail.com',
        'address' => 'Padang',
        'gender' => 'Laki-laki'
    ],
    [
        'id' => 2,
        'name' => 'Jawarianto',
        'email' => 'jawarianto@gmail.com',
        'address' => 'Cimahi',
        'gender' => 'Laki-laki'
    ],
    [
        'id' => 3,
        'name' => 'Kalimantanio',
        'email' => 'kalimantanio@gmail.com',
        'address' => 'Samarinda',
        'gender' => 'Laki-laki'
    ],
    [
        'id' => 4,
        'name' => 'Sulawesiani',
        'email' => 'sulawesiani@gmail.com',
        'address' => 'Makasar',
        'gender' => 'Perempuan'
    ],
    [
        'id' => 5,
        'name' => 'Papuani',
        'email' => 'papuani@gmail.com',
        'address' => 'Jayapura',
        'gender' => 'Perempuan'
    ]
];

$router->get('/users', function () use (&$users) {
    return response()->json($users);
});

$router->get('/users/{userId}', function ($userId) use (&$users) {
    foreach ($users as $user) {
        if ($user['id'] == $userId) {
            return response()->json($user);
        }
    }

    return response()->json([
        'message' => 'User not found'
    ], 404);
});

$router->get('/dosens', 'DosenController@index');
$router->post('/dosens', 'DosenController@store');

$router->get('/mahasiswas', 'MahasiswaController@index');
$router->post('/mahasiswas', 'MahasiswaController@store');

$router->get('/matakuliahs', 'MatakuliahController@index');
$router->post('/matakuliahs', 'MatakuliahController@store');

$router->get('/krs', 'KrsController@index');
$router->post('/krs', 'KrsController@store');

// Authentication
$router->group(['prefix' => 'auth'], function ($router) {
    $router->post('/register', 'AuthController@register');
    $router->post('/login', 'AuthController@login');
});

// Public routing
$router->get('/public/posts', 'PublicController\PostsController@index');
$router->get('/public/post/{id}', 'PublicController\PostsController@show');
$router->get('/public/post/{postId}/comments', 'CommentsController@index');
$router->post('/public/posts', 'Public\PostsController@create');

// Authenticated routing
$router->group(['middleware' => ['auth']], function ($router) {

    // Posts
    $router->get('/posts', 'PostsController@index');
    $router->post('/posts', 'PostsController@store');
    $router->get('/post/image', 'PostsController@image');
    $router->get('/post/{id}', 'PostsController@show');
    $router->put('/post/{id}', 'PostsController@update');
    $router->delete('/post/{id}', 'PostsController@destroy');

    // Comments
    $router->post('/post/{postId}/comments', 'CommentsController@store');

    // Profile
    $router->get('/profile', 'ProfilesController@show');
    $router->post('/profile', 'ProfilesController@store');
    $router->get('/profile/image/{imageName}', 'ProfilesController@image');

    // Upload Media
    $router->post('/profiles', 'ProfilesController@store');

    // Prodi
    $router->get('/prodis', 'ProdiController@index');
    $router->post('/prodis', 'ProdiController@store');
    $router->get('/prodis/{id}', 'ProdiController@show');
    $router->put('/prodis/{id}', 'ProdiController@update');
    $router->delete('/prodis/{id}', 'ProdiController@destroy');
});
