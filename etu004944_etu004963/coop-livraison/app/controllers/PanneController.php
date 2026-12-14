<?php

namespace app\controllers;

use app\models\ReferenceModel;
use app\models\PanneModel;

class PanneController extends BaseController {

	// Liste des pannes + formulaire d'ajout
	public function index() {
		$this->renderIndex([], []);
	}

	public function store() {
		$motoId = (int) $this->post('moto_id');
		$debut  = $this->dateValide($this->post('date_debut'));
		$finBrut = trim((string) $this->post('date_fin'));
		$fin    = $finBrut === '' ? null : $this->dateValide($finBrut);
		$erreurs = [];

		if (!$motoId) {
			$erreurs[] = 'Choisissez une moto.';
		}
		if (!$debut) {
			$erreurs[] = 'Date de début de panne obligatoire.';
		}
		if ($finBrut !== '' && !$fin) {
			$erreurs[] = 'Date de fin invalide.';
		}
		if ($debut && $fin && $fin < $debut) {
			$erreurs[] = 'La fin de la panne doit être après son début.';
		}

		if ($erreurs) {
			$this->renderIndex([ 'moto_id' => $motoId, 'date_debut' => $debut, 'date_fin' => $finBrut ], $erreurs);
			return;
		}
		(new PanneModel($this->app->db()))->create($motoId, $debut, $fin);
		$this->app->redirect('/pannes');
	}

	// 1. Motos disponibles à une date donnée
	public function disponibles() {
		$date = $this->dateValide($this->get('date')) ?? date('Y-m-d');
		$model = new PanneModel($this->app->db());
		$this->page('pannes/disponibles', [
			'motos' => $model->motosDisponibles($date),
			'date'  => $date,
		], 'Motos disponibles');
	}

	// 2. Taux de pannes par mois, en %, de chaque moto
	public function taux() {
		$mois = (string) $this->get('mois');
		if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mois)) {
			$mois = date('Y-m');
		}
		$model = new PanneModel($this->app->db());
		$this->page('pannes/taux', [
			'lignes' => $model->tauxPannes($mois),
			'mois'   => $mois,
			'jours'  => PanneModel::JOURS_TRAVAIL_PAR_MOIS,
		], 'Taux de pannes');
	}

	private function renderIndex(array $old, array $erreurs): void {
		$db = $this->app->db();
		$this->page('pannes/liste', [
			'pannes'  => (new PanneModel($db))->getAll(),
			'motos'   => (new ReferenceModel($db))->getMotos(),
			'old'     => $old,
			'erreurs' => $erreurs,
		], 'Pannes');
	}
}
