<?php

namespace app\models;

class TourneeModel {

	private $db;

	public function __construct($db) {
		$this->db = $db;
	}

	// ---------- Saisie ----------

	public function create(array $d): void {
		$this->db->runQuery(
			"INSERT INTO tournee (moto_id, livreur_id, trajet_id, date_debut, date_fin, recette, carburant)
			 VALUES (?, ?, ?, ?, ?, ?, ?)",
			[ $d['moto_id'], $d['livreur_id'], $d['trajet_id'], $d['date_debut'], $d['date_fin'], $d['recette'], $d['carburant'] ]
		);
	}

	// Une moto ou un livreur ne peut pas faire deux tournées en même temps
	public function chevauchement(int $motoId, int $livreurId, string $debut, string $fin): bool {
		$n = $this->db->fetchField(
			"SELECT COUNT(*) FROM tournee
			  WHERE (moto_id = ? OR livreur_id = ?) AND date_debut < ? AND date_fin > ?",
			[ $motoId, $livreurId, $fin, $debut ]
		);
		return (int) $n > 0;
	}

	// Toutes les tournées saisies
	public function getAll(): array {
		return $this->db->fetchAll(
			"SELECT t.id, t.date_debut, t.date_fin, m.immatriculation AS moto, l.nom AS livreur,
			        d.nom AS depot, z.nom AS zone, tr.distance_km, t.recette, t.carburant,
			        (t.recette - t.carburant) AS benefice
			   FROM tournee t
			   JOIN moto m    ON m.id  = t.moto_id
			   JOIN livreur l ON l.id  = t.livreur_id
			   JOIN trajet tr ON tr.id = t.trajet_id
			   JOIN depot d   ON d.id  = tr.depot_id
			   JOIN zone z    ON z.id  = tr.zone_id
			  ORDER BY t.date_debut DESC, t.id DESC"
		);
	}

	// ---------- Demandes ----------

	// 1. Liste par jour des motos et du livreur (+ km, recette, carburant)
	public function listeParJour(?string $jour = null): array {
		$sql = "SELECT DATE(t.date_debut) AS jour, m.immatriculation AS moto, l.nom AS livreur,
		               SUM(tr.distance_km) AS km, SUM(t.recette) AS recette, SUM(t.carburant) AS carburant
		          FROM tournee t
		          JOIN moto m    ON m.id  = t.moto_id
		          JOIN livreur l ON l.id  = t.livreur_id
		          JOIN trajet tr ON tr.id = t.trajet_id";
		$params = [];
		if ($jour) {
			$sql .= " WHERE DATE(t.date_debut) = ?";
			$params[] = $jour;
		}
		$sql .= " GROUP BY DATE(t.date_debut), m.id, m.immatriculation, l.id, l.nom
		          ORDER BY jour, m.immatriculation";
		return $this->db->fetchAll($sql, $params);
	}

	// 2. Total du bénéfice par moto
	public function beneficeParMoto(): array {
		return $this->db->fetchAll(
			"SELECT m.immatriculation AS moto, m.modele,
			        COALESCE(SUM(t.recette), 0) AS recette, COALESCE(SUM(t.carburant), 0) AS carburant,
			        COALESCE(SUM(t.recette - t.carburant), 0) AS benefice
			   FROM moto m
			   LEFT JOIN tournee t ON t.moto_id = m.id
			  GROUP BY m.id, m.immatriculation, m.modele
			  ORDER BY benefice DESC"
		);
	}

	// 3. Total du bénéfice par jour
	public function beneficeParJour(): array {
		return $this->db->fetchAll(
			"SELECT DATE(date_debut) AS jour, SUM(recette) AS recette, SUM(carburant) AS carburant,
			        SUM(recette - carburant) AS benefice
			   FROM tournee
			  GROUP BY DATE(date_debut)
			  ORDER BY jour"
		);
	}

	// 4. Tournées les plus rentables par jour (rang 1 = la plus rentable du jour)
	public function tourneesRentables(int $top = 3): array {
		return $this->db->fetchAll(
			"SELECT x.*
			   FROM (
			        SELECT DATE(t.date_debut) AS jour, t.id, t.date_debut, t.date_fin,
			               m.immatriculation AS moto, l.nom AS livreur, d.nom AS depot, z.nom AS zone,
			               t.recette, t.carburant, (t.recette - t.carburant) AS benefice,
			               (SELECT COUNT(*) + 1 FROM tournee t2
			                 WHERE DATE(t2.date_debut) = DATE(t.date_debut)
			                   AND (t2.recette - t2.carburant) > (t.recette - t.carburant)) AS rang
			          FROM tournee t
			          JOIN moto m    ON m.id  = t.moto_id
			          JOIN livreur l ON l.id  = t.livreur_id
			          JOIN trajet tr ON tr.id = t.trajet_id
			          JOIN depot d   ON d.id  = tr.depot_id
			          JOIN zone z    ON z.id  = tr.zone_id
			        ) x
			  WHERE x.rang <= ?
			  ORDER BY x.jour, x.rang, x.id",
			[ $top ]
		);
	}
}
