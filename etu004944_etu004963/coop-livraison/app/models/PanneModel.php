<?php

namespace app\models;

class PanneModel {

	const JOURS_TRAVAIL_PAR_MOIS = 25;

	private $db;

	public function __construct($db) {
		$this->db = $db;
	}

	public function getAll(): array {
		return $this->db->fetchAll(
			"SELECT p.id, m.immatriculation AS moto, p.date_debut, p.date_fin
			   FROM panne p
			   JOIN moto m ON m.id = p.moto_id
			  ORDER BY p.date_debut DESC, p.id DESC"
		);
	}

	public function create(int $motoId, string $debut, ?string $fin): void {
		$this->db->runQuery(
			"INSERT INTO panne (moto_id, date_debut, date_fin) VALUES (?, ?, ?)",
			[ $motoId, $debut, $fin ]
		);
	}

	// La moto est-elle en panne à cette date ?
	public function motoEnPanne(int $motoId, string $date): bool {
		$n = $this->db->fetchField(
			"SELECT COUNT(*) FROM panne
			  WHERE moto_id = ? AND ? BETWEEN date_debut AND COALESCE(date_fin, '9999-12-31')",
			[ $motoId, $date ]
		);
		return (int) $n > 0;
	}

	// 1. Motos disponibles à une date donnée
	public function motosDisponibles(string $date): array {
		return $this->db->fetchAll(
			"SELECT m.id, m.immatriculation, m.modele
			   FROM moto m
			  WHERE NOT EXISTS (
			        SELECT 1 FROM panne p
			         WHERE p.moto_id = m.id
			           AND ? BETWEEN p.date_debut AND COALESCE(p.date_fin, '9999-12-31'))
			  ORDER BY m.immatriculation",
			[ $date ]
		);
	}

	// 2. Taux de pannes (%) de chaque moto pour un mois 'YYYY-MM'
	//    taux = jours de panne dans le mois / 25 * 100 (plafonné à 100)
	public function tauxPannes(string $mois): array {
		$debut = $mois . '-01';
		$fin   = date('Y-m-t', strtotime($debut));
		return $this->db->fetchAll(
			"SELECT x.immatriculation, x.modele, x.jours_panne,
			        ROUND(LEAST(100, x.jours_panne * 100 / " . self::JOURS_TRAVAIL_PAR_MOIS . "), 2) AS taux
			   FROM (
			        SELECT m.id, m.immatriculation, m.modele,
			               COALESCE(SUM(GREATEST(0,
			                   DATEDIFF(LEAST(COALESCE(p.date_fin, ?), ?), GREATEST(p.date_debut, ?)) + 1)), 0) AS jours_panne
			          FROM moto m
			          LEFT JOIN panne p ON p.moto_id = m.id
			                           AND p.date_debut <= ?
			                           AND COALESCE(p.date_fin, ?) >= ?
			         GROUP BY m.id, m.immatriculation, m.modele
			        ) x
			  ORDER BY x.immatriculation",
			[ $fin, $fin, $debut, $fin, $fin, $debut ]
		);
	}
}
