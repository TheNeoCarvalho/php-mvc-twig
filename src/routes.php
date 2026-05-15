<?php

use core\Router;

$router = new Router();

$router->get('/', 'HomeController@index');
$router->get('/sobre/{nome}', 'HomeController@sobreP');
$router->get('/sobre', 'HomeController@sobre');

$router->get('/contato', 'ContatoController@index');

$router->get('/usuarios', 'UserController@index');
$router->get('/usuarios/criar', 'UserController@criar');
$router->post('/usuarios/salvar', 'UserController@salvar');
$router->get('/usuarios/editar/{id}', 'UserController@editar');
$router->post('/usuarios/atualizar/{id}', 'UserController@atualizar');
$router->get('/usuarios/deletar/{id}', 'UserController@deletar');
