<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () use ($router) {
    return response()->json([
        'message' => 'Selamat datang di API Manajemen Buku',
        'developer' => 'Ahmad Fauzan Abdurrohman',
        'version' => '1.0',
        'framework' => $router->app->version()
    ]);
});

// Routes untuk Book
$router->group(['prefix' => 'api/books'], function () use ($router) {
    $router->get('/', 'BookController@index');
    $router->post('/', 'BookController@store');
    $router->get('/{id}', 'BookController@show');
    $router->put('/{id}', 'BookController@update');
    $router->delete('/{id}', 'BookController@destroy');
});