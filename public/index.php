<?php
require_once '../vendor/autoload.php';

use App\Controllers\UserController;
use App\Controllers\GameController;

use App\Router\Router;

$router = new Router();

$router->addRoute('GET', 'users', [UserController:: class, 'listarUsers']);
$router->addRoute('GET', 'games', [GameController:: class, 'listarGames']);
$router->addRoute('GET', 'users/{id}', [UserController:: class, 'listarUserPorId']);
$router->addRoute('GET', 'games/{id}', [GameController:: class, 'listarGamePorId']);

$router->execute(); 
?>