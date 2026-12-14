<?php

namespace app\controllers;

use app\models\ReferenceModel;
use app\models\SalaireModel;

class SalaireController extends BaseController {

	// Salaire journalier de chaque livreur
	public function journalier() {
		$jour = $this->dateValide($this->get('date'));
		$model = new SalaireModel($this->app->db());
		$this->page('salaires/journalier', [
			'lignes' => $model->salairesJournaliers($jour),
			'jour'   => $jour,
		], 'Salaires journaliers');
	}

	// Paramètres : pourcentages + versement minimum par moto
	public function parametres() {
		$this->renderParametres([]);
	}

	public function storeTaux() {
		$haut = str_replace(',', '.', trim((string) $this->post('taux_haut')));
		$bas  = str_replace(',', '.', trim((string) $this->post('taux_bas')));
		$date = $this->dateValide($this->post('date_effet'));
		$erreurs = [];

		if (!is_numeric($haut) || $haut < 0 || $haut > 100 || !is_numeric($bas) || $bas < 0 || $bas > 100) {
			$erreurs[] = 'Les pourcentages doivent être compris entre 0 et 100.';
		}
		if (!$date) {
			$erreurs[] = "Date d'effet obligatoire.";
		}
		if ($erreurs) {
			$this->renderParametres($erreurs);
			return;
		}
		(new SalaireModel($this->app->db()))->addParametre($haut, $bas, $date);
		$this->app->redirect('/parametres');
	}

	public function storeVersementMin() {
		$motoId  = (int) $this->post('moto_id');
		$montant = str_replace(',', '.', trim((string) $this->post('montant')));
		$date    = $this->dateValide($this->post('date_effet'));
		$erreurs = [];

		if (!$motoId) {
			$erreurs[] = 'Choisissez une moto.';
		}
		if (!is_numeric($montant) || $montant < 0) {
			$erreurs[] = 'Le versement minimum doit être un nombre positif.';
		}
		if (!$date) {
			$erreurs[] = "Date d'effet obligatoire.";
		}
		if ($erreurs) {
			$this->renderParametres($erreurs);
			return;
		}
		(new SalaireModel($this->app->db()))->addVersementMin($motoId, $montant, $date);
		$this->app->redirect('/parametres');
	}

	private function renderParametres(array $erreurs): void {
		$db = $this->app->db();
		$salaire = new SalaireModel($db);
		$this->page('salaires/parametres', [
			'parametres' => $salaire->getParametres(),
			'versements' => $salaire->getVersementsMin(),
			'motos'      => (new ReferenceModel($db))->getMotos(),
			'erreurs'    => $erreurs,
		], 'Paramètres de salaire');
	}
}
