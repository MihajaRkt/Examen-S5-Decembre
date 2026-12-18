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

	$livreur = new InterfaceController();
	// $router->get('/', [$livreur, 'getAll']);

	$auth = new AuthController();
	$router->get('/', [$auth, 'showLogin']);
	$router->get('/register', [$auth, 'showRegister']);
	$router->post('/register', [$auth, 'postRegister']);
	$router->post('/login', [$auth, 'postLogin']);
	$router->post('/api/validate/register', [$auth, 'validateRegisterAjax']);
	$router->post('/api/validate/login', [$auth, 'validateLoginAjax']);

	$entretien = new EntretienController();
	$router->get('/entretiens', [$entretien, 'getAll']);
	$router->get('/entretiens/form', [$entretien, 'form']);
	$router->post('/entretiens', [$entretien, 'create']);
	$router->get('/entretiens/@id', [$entretien, 'find']);
	
}, [SecurityHeadersMiddleware::class]);
