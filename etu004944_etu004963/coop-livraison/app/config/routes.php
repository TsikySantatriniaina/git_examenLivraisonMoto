<?php

use app\controllers\HomeController;
use app\controllers\TourneeController;
use app\controllers\PanneController;
use app\controllers\SalaireController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', [ HomeController::class, 'accueil' ]);

	// Saisie des tournées
	$router->get('/tournees',          [ TourneeController::class, 'index' ]);
	$router->get('/tournees/nouveau',  [ TourneeController::class, 'form' ]);
	$router->post('/tournees',         [ TourneeController::class, 'store' ]);

	// Demandes sur les tournées
	$router->get('/liste-jour',        [ TourneeController::class, 'listeJour' ]);
	$router->get('/benefice-moto',     [ TourneeController::class, 'beneficeMoto' ]);
	$router->get('/benefice-jour',     [ TourneeController::class, 'beneficeJour' ]);
	$router->get('/rentables',         [ TourneeController::class, 'rentables' ]);

	// Pannes
	$router->get('/pannes',            [ PanneController::class, 'index' ]);
	$router->post('/pannes',           [ PanneController::class, 'store' ]);
	$router->get('/disponibles',       [ PanneController::class, 'disponibles' ]);
	$router->get('/taux-pannes',       [ PanneController::class, 'taux' ]);

	// Salaires
	$router->get('/salaires',          [ SalaireController::class, 'journalier' ]);
	$router->get('/parametres',        [ SalaireController::class, 'parametres' ]);
	$router->post('/parametres/taux',  [ SalaireController::class, 'storeTaux' ]);
	$router->post('/parametres/versement-minimum', [ SalaireController::class, 'storeVersementMin' ]);

}, [ SecurityHeadersMiddleware::class ]);
