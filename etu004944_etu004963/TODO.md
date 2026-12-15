# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL ou PostgreSQL

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git du groupe, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification du groupe

| Champ | Valeur |
|---|---|
| Étudiant 1 : nom, prénom | RAFALIARIMANANA Tsiky Santatriniaina |
| Étudiant 1 : numéro étudiant | ETU004944 |
| Étudiant 1 : user Git | tsikyniainasantatra-byte |
| Étudiant 2 : nom, prénom | ANDRIANTSILAVO Fenosoa Raissa |
| Étudiant 2 : numéro étudiant | ETU004963 |
| Étudiant 2 : user Git | fenosoaandriantsilavo-cell |
| SGBD choisi (MySQL ou PostgreSQL) | MySQL |
| Lien du dépôt Git | https://github.com/TsikySantatriniaina/git_examenLivraisonMoto |
| Date de dernière mise à jour | 14/12/2026 |

## Avancement global

| Partie | Progression (cases cochées / total) |
|---|---|
| 0. Préparation | 6/ 6 |
| 1. Conception de la base | 8/ 8 |
| 2. Jeu de données de test | 6/ 6 |
| 3. Saisie des tournées | 5/ 5 |
| 4. Requêtes : bénéfices et rentabilité | 6/ 6 |
| 5. Pannes et disponibilité | 5/ 5 |
| 6. Salaire des livreurs | 7/ 7 |
| 7. Application web (Flight MVC) | 7/ 7 |
| 8. Finalisation | 5/ 5 |

---

## 0. Préparation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Dépôt Git créé et partagé avec l'enseignant |  Tsiky | Fait | |
| [x] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée | Tsiky | Fait | |
| [x] | Structure MVC en place (`controllers`, `models`, `views`, `config`) | Tsiky | Fait | |
| [x] | Connexion à la base configurée et testée | Raissa | Fait | |
| [x] | Répartition des tâches entre les deux membres du binôme | Tsiky | Fait | |
| [x] | Lecture complète du sujet et liste des questions au besoin | Raissa | Fait | |


## 1. Conception de la base de données

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) | Raissa| Fait | docs/conception_bdd.md |
| [x] | Modèle conceptuel de données (MCD) dessiné |Raissa | Fait | docs/schema_bdd.pdf p.1 |
| [x] | Modèle logique de données (MLD) rédigé |Tsiky | Fait | docs/conception_bdd.md + schema_bdd.pdf p.2 |
| [x] | Tables de référence : motos, livreurs, dépôts, zones de livraison | Raissa| Fait | sql/create_tables.sql |
| [x] | Distance en km définie par couple (dépôt de départ, zone de livraison) | Tsiky | Fait | table trajet, UNIQUE(depot, zone) |
| [x] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone | Tsiky| Fait | tournee (dépôt/zone via trajet) |
| [x] | Table des pannes de moto (date de début, date de fin) |Raissa | Fait | date_fin NULL = en cours |
| [x] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés) |Tsiky | Fait | historisés par date_effet |

Livrables de cette partie : schéma (image ou PDF) et script `create_tables.sql` dans le dépôt.

## 2. Jeu de données de test

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Script `insert_data.sql` créé |Tsiky | Fait | sql/insert_data.sql |
| [x] | Au moins 4 motos et 4 livreurs | Tsiky| Fait | 4 motos, 4 livreurs |
| [x] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances |Raissa | Fait | 2 dépôts, 5 zones, 9 trajets |
| [x] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour | Raissa| Fait | 156 tournées, 16/11 au 07/12, 6 à 8 par jour |
| [x] | Cas particuliers présents : un livreur sur deux motos à deux jours différents |Raissa | Fait | chaque livreur change de moto d'un jour à l'autre |
| [x] | Pannes insérées, dont une qui chevauche deux mois |Tsiky | Fait | moto 3 : 28/11 au 03/12 |


## 3. Saisie des tournées

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Formulaire de saisie : date et heure de début |Tsiky | Réalisé | Champ datetime-local dans form.php. |
| [x] | Formulaire de saisie : date et heure de fin | Raissa | Réalisé | Champ datetime-local dans form.php. |
| [x] | Formulaire de saisie : montant de la recette (frais de livraison encaissés) |Raissa | Réalisé | Champ numérique avec contrôle de valeur positive ou nulle. |
| [x] | Formulaire de saisie : montant du carburant |Tsiky | Réalisé | Champ numérique avec contrôle de valeur positive ou nulle. |
| [x] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début |Raissa | | |


## 4. Requêtes : bénéfices et rentabilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | 1. Liste par jour des motos et du livreur correspondant |Tsiky | Fait | Requête SQL réalisée |
| [x] | 1.a Colonne « kilomètres effectués » |Tsiky | Fait | Distance calculée depuis le trajet |
| [x] | 1.b Colonne « montant recette » |Raissa | Fait | Total des recettes |
| [x] | 1.c Colonne « montant carburant » |Tsiky | Fait | Total du carburant |
| [x] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant | Raissa| Fait | Calcul réalisé |
| [x] | 3. Total du montant bénéfice par jour |Raissa | Fait | Calcul réalisé |
| [x] | 4. Tournées les plus rentables par jour |Raissa | Fait | Classement des tournées réalisé |

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie d'une période de panne pour une moto |Tsiky | Fait | Formulaire et enregistrement disponibles |
| [x] | 1. Motos disponibles à une date donnée (non en panne à cette date) |Tsiky | Fait | Requête avec `NOT EXISTS` |
| [x] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois) |Tsiky | Fait | Calcul avec 25 jours |
| [ ] | Cas testé : panne à cheval sur deux mois |Raissa | À faire | Calcul prévu, test à effectuer |
| [ ] | Résultats vérifiés à la main sur un exemple |Raissa | À faire | Vérification manuelle nécessaire |

## 6. Salaire des livreurs

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie du versement minimum par moto | Raissa| Fait | Formulaire disponible |
| [x] | Versement du jour = total des recettes de la moto pour la journée |Raissa | Fait | Somme des recettes calculée |
| [x] | Règle : 25 % du versement si versement ≥ minimum |Tsiky| Fait | Règle programmée |
| [x] | Règle : 8 % du versement si versement < minimum |Tsiky | Fait | Règle programmée |
| [x] | Pourcentages (25 % et 8 %) modifiables depuis l'application |Raissa | Fait | Paramètres avec date d'effet |
| [x] | Affichage du salaire journalier de chaque livreur |Raissa | Fait | Page disponible |
| [ ] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés |Tsiky | À faire | Historique prévu, test nécessaire |

Indice de conception : conserver l'historique des paramètres avec une date d'application, ou enregistrer le pourcentage utilisé au moment du calcul.

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Routes définies et documentées |Raissa | Fait | Routes présentes dans `routes.php` |
| [x] | Page liste journalière motos / livreurs (requête 1) |Raissa | Fait | Page disponible |
| [x] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3) |Tsiky | Fait | Pages disponibles |
| [x] | Page des tournées les plus rentables par jour (requête 4) |Tsiky | Fait | Page disponible |
| [x] | Pages pannes : saisie, motos disponibles, taux de pannes |Raissa | Fait | Pages disponibles |
| [x] | Page salaire journalier et page de paramétrage des pourcentages |Tsiky | Fait | Pages disponibles |
| [x] | Navigation entre les pages (menu) |Raissa | Fait | Navigation présente |

## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Application testée de bout en bout avec le jeu de données |Tsiky | Fait | Tests fonctionnels à effectuer |
| [x] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` |Raissa et Tsiky | Fait | Fichiers présents |
| [x] | `README.md` : installation, identifiants de test, répartition du travail |Tsiky | En cours | Installation documentée, répartition à compléter |
| [x] | Dernier commit poussé avant l'heure limite |Tsiky | Fait ||
| [x] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes |Tsiky et Raissa | Fait | À préparer |

## Journal de bord 

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| | | | |
| | | | |
| | | | |


