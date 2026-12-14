<?php

namespace app\controllers;

use app\models\ReferenceModel;
use app\models\TourneeModel;
use app\models\PanneModel;

class TourneeController extends BaseController {

	// Liste de toutes les tournées saisies
	public function index() {
		$model = new TourneeModel($this->app->db());
		$this->page('tournees/liste', [ 'tournees' => $model->getAll() ], 'Tournées');
	}

	// Formulaire de saisie d'une tournée
	public function form() {
		$this->renderForm([], []);
	}

	// Enregistrement d'une tournée
	public function store() {
		$db = $this->app->db();
		$old = [
			'moto_id'    => (int) $this->post('moto_id'),
			'livreur_id' => (int) $this->post('livreur_id'),
			'trajet_id'  => (int) $this->post('trajet_id'),
			'date_debut' => (string) $this->post('date_debut'),
			'date_fin'   => (string) $this->post('date_fin'),
			'recette'    => (string) $this->post('recette'),
			'carburant'  => (string) $this->post('carburant'),
		];
		$erreurs = [];

		$debut = $this->versSql($old['date_debut']);
		$fin   = $this->versSql($old['date_fin']);

		if (!$old['moto_id'] || !$old['livreur_id'] || !$old['trajet_id']) {
			$erreurs[] = 'Choisissez une moto, un livreur et un trajet.';
		}
		if (!$debut || !$fin) {
			$erreurs[] = 'Date et heure de début et de fin obligatoires.';
		} elseif ($fin <= $debut) {
			$erreurs[] = 'La fin de la tournée doit être après son début.';
		}
		if (!is_numeric($old['recette']) || $old['recette'] < 0) {
			$erreurs[] = 'Le montant de la recette doit être un nombre positif.';
		}
		if (!is_numeric($old['carburant']) || $old['carburant'] < 0) {
			$erreurs[] = 'Le montant du carburant doit être un nombre positif.';
		}

		if (!$erreurs) {
			$panne = new PanneModel($db);
			$tournee = new TourneeModel($db);
			if ($panne->motoEnPanne($old['moto_id'], substr($debut, 0, 10))) {
				$erreurs[] = 'Cette moto est en panne à cette date.';
			}
			if ($tournee->chevauchement($old['moto_id'], $old['livreur_id'], $debut, $fin)) {
				$erreurs[] = 'Cette moto ou ce livreur a déjà une tournée sur cette période.';
			}
		}

		if ($erreurs) {
			$this->renderForm($old, $erreurs);
			return;
		}

		$old['date_debut'] = $debut;
		$old['date_fin']   = $fin;
		(new TourneeModel($db))->create($old);
		$this->app->redirect('/tournees');
	}

	// ---------- Demandes ----------

	// 1. Liste par jour des motos et du livreur correspondant
	public function listeJour() {
		$jour = $this->dateValide($this->get('date'));
		$model = new TourneeModel($this->app->db());
		$this->page('rapports/liste_jour', [
			'lignes' => $model->listeParJour($jour),
			'jour'   => $jour,
		], 'Liste par jour');
	}

	// 2. Total du bénéfice par moto
	public function beneficeMoto() {
		$model = new TourneeModel($this->app->db());
		$this->page('rapports/benefice_moto', [ 'lignes' => $model->beneficeParMoto() ], 'Bénéfice par moto');
	}

	// 3. Total du bénéfice par jour
	public function beneficeJour() {
		$model = new TourneeModel($this->app->db());
		$this->page('rapports/benefice_jour', [ 'lignes' => $model->beneficeParJour() ], 'Bénéfice par jour');
	}

	// 4. Tournées les plus rentables par jour
	public function rentables() {
		$top = (int) $this->get('top');
		if ($top < 1) {
			$top = 3;
		}
		$model = new TourneeModel($this->app->db());
		$this->page('rapports/rentables', [
			'lignes' => $model->tourneesRentables($top),
			'top'    => $top,
		], 'Tournées les plus rentables');
	}

	// ---------- Utilitaires ----------

	private function renderForm(array $old, array $erreurs): void {
		$ref = new ReferenceModel($this->app->db());
		$this->page('tournees/form', [
			'motos'    => $ref->getMotos(),
			'livreurs' => $ref->getLivreurs(),
			'trajets'  => $ref->getTrajets(),
			'old'      => $old,
			'erreurs'  => $erreurs,
		], 'Nouvelle tournée');
	}

	// '2026-12-01T07:30' (datetime-local) => '2026-12-01 07:30:00' ou null
	private function versSql(string $valeur): ?string {
		$valeur = str_replace('T', ' ', trim($valeur));
		if (strlen($valeur) === 16) {
			$valeur .= ':00';
		}
		$d = \DateTime::createFromFormat('Y-m-d H:i:s', $valeur);
		return ($d && $d->format('Y-m-d H:i:s') === $valeur) ? $valeur : null;
	}
}
