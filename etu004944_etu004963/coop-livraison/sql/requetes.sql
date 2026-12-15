USE coop_livraison;

-- Le jour d'une tournée est la date de date_debut.
SELECT
    DATE(t.date_debut) AS jour,
    m.immatriculation AS moto,
    l.nom AS livreur,
    SUM(tr.distance_km) AS kilometres_effectues,
    SUM(t.recette) AS montant_recette,
    SUM(t.carburant) AS montant_carburant
FROM tournee t
JOIN moto m ON m.id = t.moto_id
JOIN livreur l ON l.id = t.livreur_id
JOIN trajet tr ON tr.id = t.trajet_id
GROUP BY DATE(t.date_debut), m.id, m.immatriculation, l.id, l.nom
ORDER BY jour, moto;

-- 2. Total du bénéfice par moto (bénéfice = recette - carburant)
SELECT
    m.immatriculation AS moto,
    m.modele,
    COALESCE(SUM(t.recette), 0) AS total_recette,
    COALESCE(SUM(t.carburant), 0) AS total_carburant,
    COALESCE(SUM(t.recette - t.carburant), 0) AS total_benefice
FROM moto m
LEFT JOIN tournee t ON t.moto_id = m.id
GROUP BY m.id, m.immatriculation, m.modele
ORDER BY total_benefice DESC;

-- 3. Total du bénéfice par jour
SELECT
    DATE(t.date_debut) AS jour,
    SUM(t.recette) AS total_recette,
    SUM(t.carburant) AS total_carburant,
    SUM(t.recette - t.carburant) AS total_benefice
FROM tournee t
GROUP BY DATE(t.date_debut)
ORDER BY jour;

-- 4. Les 3 tournées les plus rentables de chaque jour.
-- Le classement est calculé par jour ; les ex-aequo sont conservés.
SELECT classement.*
FROM (
    SELECT
        DATE(t.date_debut) AS jour,
        t.id AS id_tournee,
        t.date_debut,
        m.immatriculation AS moto,
        l.nom AS livreur,
        d.nom AS depot,
        z.nom AS zone,
        t.recette,
        t.carburant,
        (t.recette - t.carburant) AS benefice,
        1 + (
            SELECT COUNT(*)
            FROM tournee t2
            WHERE DATE(t2.date_debut) = DATE(t.date_debut)
              AND (t2.recette - t2.carburant) > (t.recette - t.carburant)
        ) AS rang
    FROM tournee t
    JOIN moto m ON m.id = t.moto_id
    JOIN livreur l ON l.id = t.livreur_id
    JOIN trajet tr ON tr.id = t.trajet_id
    JOIN depot d ON d.id = tr.depot_id
    JOIN zone z ON z.id = tr.zone_id
) AS classement
WHERE classement.rang <= 3
ORDER BY classement.jour, classement.rang, classement.id_tournee;

-- Requête complémentaire - motos disponibles à une date donnée.
-- Remplacer '2026-12-01' par la date recherchée.
SELECT m.id, m.immatriculation, m.modele
FROM moto m
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.moto_id = m.id
      AND '2026-12-01' BETWEEN p.date_debut AND COALESCE(p.date_fin, '9999-12-31')
)
ORDER BY m.immatriculation;

-- Requête complémentaire - taux de panne pour un mois donné.
-- Remplacer les dates du mois si nécessaire. Le dénominateur est 25 jours.
SELECT
    m.immatriculation,
    m.modele,
    COALESCE(SUM(
        GREATEST(0, DATEDIFF(
            LEAST(COALESCE(p.date_fin, '2026-11-30'), '2026-11-30'),

