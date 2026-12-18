<?php

use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use app\models\Bungalow;
use app\models\Reservation;
use Bungalows\Base;
use Bungalows\Demande;
use Bungalows\Disponibilite;
use Bungalows\Models\Fermeture;
use Bungalows\Models\Reservation as ReservationDisponibilite;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() use ($app) {
		$db = Base::ouvrir();
		$app->render('accueil', donneesAccueil($db));
	});

	$router->post('/devis', function() use ($app) {
		$db = Base::ouvrir();
		$bungalows = new Bungalow($db);
		$disponibilite = new Disponibilite(
			new ReservationDisponibilite($db),
			new Fermeture($db)
		);
		$jour = (string) ($_POST['jour'] ?? date('Y-m-d'));
		$saisie = [
			'id_bungalow' => filter_var($_POST['id_bungalow'] ?? null, FILTER_VALIDATE_INT) ?: 0,
			'arrivee' => trim((string) ($_POST['arrivee'] ?? '')),
			'depart' => trim((string) ($_POST['depart'] ?? '')),
			'adultes' => filter_var($_POST['adultes'] ?? null, FILTER_VALIDATE_INT),
			'enfants' => filter_var($_POST['enfants'] ?? null, FILTER_VALIDATE_INT),
		];
		$adulteValide = is_int($saisie['adultes']);
		$enfantsValides = is_int($saisie['enfants']);
		$demande = new Demande($bungalows);
		$erreurDate = $demande->verifierDates($saisie['arrivee'], $saisie['depart'], $jour);

		if ($erreurDate !== null) {
			$erreurs = [$erreurDate];
		} elseif (!$adulteValide || !$enfantsValides) {
			$erreurs = ['Les nombres d’adultes et d’enfants doivent être des entiers.'];
		} else {
			$erreurs = $demande->verifier(
				$saisie['arrivee'],
				$saisie['depart'],
				$jour,
				$saisie['adultes'],
				$saisie['enfants'],
				$saisie['id_bungalow']
			);
		}

		if ($erreurs === [] && !$disponibilite->estDisponible(
			$saisie['id_bungalow'],
			$saisie['arrivee'],
			$saisie['depart']
		)) {
			$erreurs[] = 'Le bungalow n’est pas disponible pour ces dates.';
		}

		$donnees = donneesAccueil($db);
		$donnees['jour'] = $jour;
		$donnees['saisie'] = $saisie;
		$donnees['resultat'] = [
			'erreurs' => $erreurs,
			'lignes' => $erreurs === [] ? [['Résultat', 'demande acceptable']] : [],
		];
		$app->render('accueil', $donnees);
	});

	$router->get('/hello-world/@name', function($name) {
		echo '<h1>Hello world! Oh hey '.$name.'!</h1>';
	});

	$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
	});

}, [ SecurityHeadersMiddleware::class ]);

function donneesAccueil(\PDO $db): array
{
	return [
		'bungalows' => (new Bungalow($db))->listerTous(),
		'reservations' => (new Reservation($db))->listerAvecBungalow(),
		'jour' => date('Y-m-d'),
		'saisie' => [],
		'resultat' => null,
		'message' => null,
	];
}
