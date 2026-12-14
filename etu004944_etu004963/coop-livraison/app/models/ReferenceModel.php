<?php

namespace app\models;

class ReferenceModel {

	private $db;

	public function __construct($db) {
		$this->db = $db;
	}

	public function getMotos(): array {
		return $this->db->fetchAll("SELECT * FROM moto ORDER BY immatriculation");
	}

	public function getLivreurs(): array {
		return $this->db->fetchAll("SELECT * FROM livreur ORDER BY nom");
	}

	// Trajets avec dépôt, zone et distance
	public function getTrajets(): array {
		return $this->db->fetchAll(
			"SELECT tr.id, d.nom AS depot, z.nom AS zone, tr.distance_km
			   FROM trajet tr
			   JOIN depot d ON d.id = tr.depot_id
			   JOIN zone z  ON z.id = tr.zone_id
			  ORDER BY d.nom, z.nom"
		);
	}
}
