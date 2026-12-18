<?php

use app\controllers\AccueilController;
use app\controllers\AnnulationController;
use app\controllers\ApiExampleController;
use app\controllers\DevisController;
use app\controllers\ReservationController;
use app\controllers\RechercheArriveeLibreController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\net\Router;

/**
 * @var Router $router
 */
$router->group('', function (Router $router): void {
    $router->get('/', [AccueilController::class, 'index']);
    $router->post('/devis', [DevisController::class, 'calculer']);
    $router->post('/annuler/@id:[0-9]+', [AnnulationController::class, 'annuler']);
    $router->post('/reserver', [ReservationController::class, 'reserver']);
    $router->post('/prochaine-arrivee-libre', [RechercheArriveeLibreController::class, 'rechercher']);

    $router->get('/hello-world/@name', function ($name): void {
        echo '<h1>Hello world! Oh hey ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '!</h1>';
    });

    $router->group('/api', function (Router $router): void {
        $router->get('/users', [ApiExampleController::class, 'getUsers']);
        $router->get('/users/@id:[0-9]', [ApiExampleController::class, 'getUser']);
        $router->post('/users/@id:[0-9]', [ApiExampleController::class, 'updateUser']);
    });
}, [SecurityHeadersMiddleware::class]);
