<?php

namespace app\models;

class SalaireModel {

	private $db;

	public function __construct($db) {
		$this->db = $db;
	}

	// Salaire journalier de chaque livreur.
	// versement = total des recettes de la moto pour la journée.
	// Les taux et le versement minimum utilisés sont ceux EN VIGUEUR à la date de la journée
	// (dernière ligne dont date_effet <= jour) : une modification ne change pas le passé.
	public function salairesJournaliers(?string $jour = null): array {
		$sql = "SELECT j.jour, l.nom AS livreur, m.immatriculation AS moto, v.versement,
		               COALESCE(vm.montant, 0) AS versement_min,
		               ps.taux_haut, ps.taux_bas,
		               CASE WHEN v.versement >= COALESCE(vm.montant, 0) THEN ps.taux_haut ELSE ps.taux_bas END AS taux,
		               ROUND(v.versement * CASE WHEN v.versement >= COALESCE(vm.montant, 0)
		                                        THEN ps.taux_haut ELSE ps.taux_bas END / 100, 0) AS salaire
		          FROM (SELECT DATE(date_debut) AS jour, moto_id, livreur_id
		                  FROM tournee GROUP BY DATE(date_debut), moto_id, livreur_id) j
		          JOIN (SELECT DATE(date_debut) AS jour, moto_id, SUM(recette) AS versement
		                  FROM tournee GROUP BY DATE(date_debut), moto_id) v
		                 ON v.jour = j.jour AND v.moto_id = j.moto_id
		          JOIN moto m    ON m.id = j.moto_id
		          JOIN livreur l ON l.id = j.livreur_id
		          LEFT JOIN versement_minimum vm ON vm.id = (
		                SELECT x.id FROM versement_minimum x
		                 WHERE x.moto_id = j.moto_id AND x.date_effet <= j.jour
		                 ORDER BY x.date_effet DESC, x.id DESC LIMIT 1)
		          LEFT JOIN parametre_salaire ps ON ps.id = (
		                SELECT p.id FROM parametre_salaire p
		                 WHERE p.date_effet <= j.jour
		                 ORDER BY p.date_effet DESC, p.id DESC LIMIT 1)";
		$params = [];
		if ($jour) {
			$sql .= " WHERE j.jour = ?";
			$params[] = $jour;
		}
		$sql .= " ORDER BY j.jour, l.nom";
		return $this->db->fetchAll($sql, $params);
	}

	// ---------- Pourcentages ----------

	public function getParametres(): array {
		return $this->db->fetchAll("SELECT * FROM parametre_salaire ORDER BY date_effet DESC, id DESC");
	}

	// Modifier les pourcentages = ajouter une ligne avec sa date d'effet
	public function addParametre($haut, $bas, string $dateEffet): void {
		$this->db->runQuery(
			"INSERT INTO parametre_salaire (taux_haut, taux_bas, date_effet) VALUES (?, ?, ?)",
			[ $haut, $bas, $dateEffet ]
		);
	}

	// ---------- Versement minimum par moto ----------

	public function getVersementsMin(): array {
		return $this->db->fetchAll(
			"SELECT vm.id, m.immatriculation AS moto, vm.montant, vm.date_effet
			   FROM versement_minimum vm
			   JOIN moto m ON m.id = vm.moto_id
			  ORDER BY m.immatriculation, vm.date_effet DESC, vm.id DESC"
		);
	}

	public function addVersementMin(int $motoId, $montant, string $dateEffet): void {
		$this->db->runQuery(
			"INSERT INTO versement_minimum (moto_id, montant, date_effet) VALUES (?, ?, ?)",
			[ $motoId, $montant, $dateEffet ]
		);
	}
}
