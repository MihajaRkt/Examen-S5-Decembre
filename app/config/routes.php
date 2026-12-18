<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\EntretienController;
use app\controllers\InterfaceController;

use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {

	
}, [SecurityHeadersMiddleware::class]);
