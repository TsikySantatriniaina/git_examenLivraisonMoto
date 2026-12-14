-- Requêtes du TP – Coopérative de livraison à moto
-- SGBD : MySQL 8+
-- Exécuter après create_tables.sql et insert_data.sql.
-- Modifier les variables ci-dessous selon le test souhaité.

USE coop_livraison;

SET @jour = '2026-12-01';
SET @mois = '2026-12';
SET @top = 3;

-- ============================================================
-- 1. Liste journalière des motos et des livreurs
-- Kilomètres = somme des distances des trajets effectués.
-- Une ligne par jour, moto et livreur.
-- ============================================================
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
WHERE DATE(t.date_debut) = @jour
GROUP BY DATE(t.date_debut), m.id, m.immatriculation, l.id, l.nom
ORDER BY m.immatriculation, l.nom;

-- Variante : liste de toutes les journées (retirer le WHERE ci-dessus).
-- ============================================================
-- 2. Total du bénéfice par moto
-- Bénéfice = recette - carburant.
-- ============================================================
SELECT
    m.id,
    m.immatriculation AS moto,
    m.modele,
    COALESCE(SUM(t.recette), 0) AS total_recette,
    COALESCE(SUM(t.carburant), 0) AS total_carburant,
    COALESCE(SUM(t.recette - t.carburant), 0) AS benefice_total
FROM moto m
LEFT JOIN tournee t ON t.moto_id = m.id
GROUP BY m.id, m.immatriculation, m.modele
ORDER BY benefice_total DESC;

-- ============================================================
-- 3. Total du bénéfice par jour
-- Le jour d'une tournée est la date de son début.
-- ============================================================
SELECT
    DATE(date_debut) AS jour,
    SUM(recette) AS total_recette,
    SUM(carburant) AS total_carburant,
    SUM(recette - carburant) AS benefice_total
FROM tournee
GROUP BY DATE(date_debut)
ORDER BY jour;

-- ============================================================
-- 4. Les tournées les plus rentables de chaque jour
-- @top indique le nombre de rangs à afficher par jour.
-- Les ex-aequo sont conservés.
-- ============================================================
SELECT classement.*
FROM (
    SELECT
        DATE(t.date_debut) AS jour,
        t.id AS tournee_id,
        t.date_debut,
        t.date_fin,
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
        ) AS rang_journalier
    FROM tournee t
    JOIN moto m ON m.id = t.moto_id
    JOIN livreur l ON l.id = t.livreur_id
    JOIN trajet tr ON tr.id = t.trajet_id
    JOIN depot d ON d.id = tr.depot_id
    JOIN zone z ON z.id = tr.zone_id
) AS classement
WHERE classement.rang_journalier <= @top
ORDER BY classement.jour, classement.rang_journalier, classement.tournee_id;

-- ============================================================
-- 5. Motos disponibles à une date donnée
-- Une panne dont la date_fin est NULL est toujours en cours.
-- Les deux bornes de la période de panne sont incluses.
-- ============================================================
SELECT m.id, m.immatriculation, m.modele
FROM moto m
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.moto_id = m.id
      AND @jour BETWEEN p.date_debut AND COALESCE(p.date_fin, '9999-12-31')
)
ORDER BY m.immatriculation;

-- ============================================================
-- 6. Taux de pannes par moto pour le mois @mois (format YYYY-MM)
-- Taux = jours de panne / 25 * 100, plafonné à 100 %.
-- Une panne à cheval sur deux mois est découpée entre les mois.
-- ============================================================
WITH bornes AS (
    SELECT
        STR_TO_DATE(CONCAT(@mois, '-01'), '%Y-%m-%d') AS debut_mois,
        LAST_DAY(STR_TO_DATE(CONCAT(@mois, '-01'), '%Y-%m-%d')) AS fin_mois
)
SELECT
    m.immatriculation,
    m.modele,
    COALESCE(SUM(
        GREATEST(
            0,
            DATEDIFF(
                LEAST(COALESCE(p.date_fin, b.fin_mois), b.fin_mois),
                GREATEST(p.date_debut, b.debut_mois)
            ) + 1
        )
    ), 0) AS jours_panne,
    ROUND(
        LEAST(
            100,
            COALESCE(SUM(
                GREATEST(
                    0,
                    DATEDIFF(
                        LEAST(COALESCE(p.date_fin, b.fin_mois), b.fin_mois),
                        GREATEST(p.date_debut, b.debut_mois)
                    ) + 1
                )
            ), 0) * 100 / 25
        ),
        2
    ) AS taux_panne_pourcent
FROM moto m
CROSS JOIN bornes b
LEFT JOIN panne p
       ON p.moto_id = m.id
      AND p.date_debut <= b.fin_mois
      AND COALESCE(p.date_fin, b.fin_mois) >= b.debut_mois
GROUP BY m.id, m.immatriculation, m.modele
ORDER BY m.immatriculation;

-- ============================================================
-- 7. Salaire journalier de chaque livreur
-- Versement du jour = total des recettes de la moto pour la journée.
-- Les paramètres et minimums sont ceux dont la date_effet est la
-- plus récente tout en restant <= au jour calculé.
-- ============================================================
SELECT
    j.jour,
    l.nom AS livreur,
    m.immatriculation AS moto,
    v.versement,
    COALESCE(vm.montant, 0) AS versement_minimum,
    ps.taux_haut,
    ps.taux_bas,
    CASE
        WHEN v.versement >= COALESCE(vm.montant, 0) THEN ps.taux_haut
        ELSE ps.taux_bas
    END AS taux_applique,
    ROUND(
        v.versement *
        CASE
            WHEN v.versement >= COALESCE(vm.montant, 0) THEN ps.taux_haut
            ELSE ps.taux_bas
        END / 100,
        0
    ) AS salaire
FROM (
    SELECT DATE(date_debut) AS jour, moto_id, livreur_id
    FROM tournee
    GROUP BY DATE(date_debut), moto_id, livreur_id
) j
JOIN (
    SELECT DATE(date_debut) AS jour, moto_id, SUM(recette) AS versement
    FROM tournee
    GROUP BY DATE(date_debut), moto_id
) v ON v.jour = j.jour AND v.moto_id = j.moto_id
JOIN moto m ON m.id = j.moto_id
JOIN livreur l ON l.id = j.livreur_id
LEFT JOIN versement_minimum vm ON vm.id = (
    SELECT vm2.id
    FROM versement_minimum vm2
    WHERE vm2.moto_id = j.moto_id
      AND vm2.date_effet <= j.jour
    ORDER BY vm2.date_effet DESC, vm2.id DESC
    LIMIT 1
)
LEFT JOIN parametre_salaire ps ON ps.id = (
    SELECT ps2.id
    FROM parametre_salaire ps2
    WHERE ps2.date_effet <= j.jour
    ORDER BY ps2.date_effet DESC, ps2.id DESC
    LIMIT 1
)
WHERE j.jour = @jour
ORDER BY j.jour, l.nom;

-- Remarque de conception :
-- si plusieurs livreurs conduisent la même moto le même jour,
-- le versement de référence reste le total journalier de cette moto,
-- conformément à la règle de gestion RG10.
