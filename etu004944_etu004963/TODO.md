# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL

## Consignes
- Cocher chaque tâche terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Qui** avec le responsable.
- Faire un commit et pousser (`git push`) à chaque étape terminée.
- Indiquer les blocages ou remarques utiles.

## Identification du groupe

| Champ | Valeur |
|---|---|
| Étudiant 1 : nom, prénom | RAFALIARIMANANA Tsiky Santatriniaina |
| Étudiant 1 : numéro étudiant | ETU004944 |
| Étudiant 1 : user Git | tsikyniainasantatra-byte |
| Étudiant 2 : nom, prénom | ANDRIANTSILAVO Fenosoa Raissa |
| Étudiant 2 : numéro étudiant | ETU004963 |
| Étudiant 2 : user Git | fenosoaandriantsilavo-cell |
| SGBD choisi | MySQL |
| Lien du dépôt Git | https://github.com/TsikySantatriniaina/git_examenLivraisonMoto |
| Date de mise à jour | 14/12/2026 |

## Avancement global

| Partie | Progression |
|---|---:|
| 0. Préparation | 6/6 |
| 1. Conception de la base | 8/8 |
| 2. Jeu de données de test | 6/6 |
| 3. Saisie des tournées | 5/5 |
| 4. Requêtes : bénéfices et rentabilité | 7/7 |
| 5. Pannes et disponibilité | 5/5 |
| 6. Salaire des livreurs | 7/7 |
| 7. Application web (Flight MVC) | 7/7 |
| 8. Finalisation | 3/5 |
---

## 0. Préparation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Dépôt Git créé et partagé avec l'enseignant | Tsiky | Fait | |
| [x] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée | Tsiky | Fait | |
| [x] | Structure MVC en place (`controllers`, `models`, `views`, `config`) | Tsiky | Fait | |
| [x] | Connexion à la base configurée et testée | Raissa | Fait | |
| [x] | Répartition des tâches entre les deux membres du binôme | Tsiky | Fait | |
| [x] | Lecture complète du sujet et liste des questions au besoin | Raissa | Fait | |

## 1. Conception de la base de données

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Règles de gestion listées | Raissa | Fait | `docs/conception_bdd.md` |
| [x] | Modèle conceptuel de données (MCD) dessiné | Raissa | Fait | `docs/schema_bdd.pdf`, page 1 |
| [x] | Modèle logique de données (MLD) rédigé | Tsiky | Fait | `docs/conception_bdd.md` et PDF, page 2 |
| [x] | Tables de référence : motos, livreurs, dépôts, zones | Raissa | Fait | `sql/create_tables.sql` |
| [x] | Distance définie par couple (dépôt, zone) | Tsiky | Fait | Table `trajet`, contrainte UNIQUE |
| [x] | Table des tournées avec dates, recette, carburant, moto, livreur et trajet | Tsiky | Fait | Dépôt et zone liés via `trajet` |
| [x] | Table des pannes de moto | Raissa | Fait | `date_fin` NULL = panne en cours |
| [x] | Paramètres du salaire historisés | Tsiky | Fait | `versement_minimum` et `parametre_salaire` |

## 2. Jeu de données de test

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Script `insert_data.sql` créé | Tsiky | Fait | `sql/insert_data.sql` |
| [x] | Au moins 4 motos et 4 livreurs | Tsiky | Fait | 4 motos et 4 livreurs |
| [x] | Au moins 2 dépôts et 4 zones avec distances | Raissa | Fait | 2 dépôts, 5 zones et 9 trajets |
| [x] | Tournées sur au moins 2 mois, plusieurs tournées par jour | Raissa | Fait | Données du 16/11 au 07/12/2026 |
| [x] | Un livreur utilise deux motos à des jours différents | Raissa | Fait | Cas présent dans les données |
| [x] | Pannes insérées, dont une traversant deux mois | Tsiky | Fait | Moto 3 : 28/11 au 03/12/2026 |

## 3. Saisie des tournées

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Formulaire : date et heure de début | Tsiky | Fait | `datetime-local` |
| [x] | Formulaire : date et heure de fin | Raissa | Fait | `datetime-local` |
| [x] | Formulaire : montant de la recette | Raissa | Fait | Valeur numérique positive ou nulle |
| [x] | Formulaire : montant du carburant | Raissa | Fait | Valeur numérique positive ou nulle |
| [x] | Contrôle des dates et des chevauchements moto/livreur | Tsiky | Fait | Fin après début, moto et livreur non déjà occupés |

## 4. Requêtes : bénéfices et rentabilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | 1. Liste par jour des motos et du livreur | Tsiky | Fait | `TourneeModel::listeParJour()` |
| [x] | 1.a Kilomètres effectués | Tsiky | Fait | Somme des distances des trajets |
| [x] | 1.b Montant recette | Raissa | Fait | Somme des recettes |
| [x] | 1.c Montant carburant | Tsiky | Fait | Somme du carburant |
| [x] | 2. Bénéfice total par moto | Raissa | Fait | Recette − carburant |
| [x] | 3. Bénéfice total par jour | Tsiky | Fait | Regroupement par date de début |
| [x] | 4. Tournées les plus rentables par jour | Raissa | Fait | Classement journalier, ex æquo conservés |

Livrable : `sql/requetes.sql` contient les requêtes numérotées du sujet.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie d'une période de panne pour une moto | Raissa | Fait | `PanneController` et vue `pannes/liste.php` |
| [x] | 1. Motos disponibles à une date donnée | Raissa | Fait | `PanneModel::motosDisponibles()` |
| [x] | 2. Taux de pannes mensuel par moto | Tsiky | Fait | Base de 25 jours, taux plafonné à 100 % |
| [x] | Cas testé : panne à cheval sur deux mois | Tsiky | Fait | Moto 3 : 3 jours en novembre + 3 jours en décembre |
| [x] | Résultat vérifié manuellement sur cet exemple | Tsiky | Fait | 3 / 25 × 100 = 12 % pour chaque mois |

## 6. Salaire des livreurs

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie du versement minimum par moto | Tsiky | Fait | Historique avec date d'effet |
| [x] | Versement du jour = total des recettes de la moto | Tsiky | Fait | Agrégation par moto et jour |
| [x] | 25 % si versement ≥ minimum | Raissa | Fait | Taux haut paramétrable |
| [x] | 8 % si versement < minimum | Raissa | Fait | Taux bas paramétrable |
| [x] | Pourcentages modifiables depuis l'application | Tsiky | Fait | Ajout d'une ligne historisée |
| [x] | Affichage du salaire journalier de chaque livreur | Raissa | Fait | `SalaireModel::salairesJournaliers()` |
| [x] | Conservation des anciens salaires après modification | Tsiky | Fait | Sélection des paramètres selon `date_effet` |

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Routes définies et documentées | Tsiky | Fait | `app/config/routes.php` et README |
| [x] | Page liste journalière (requête 1) | Tsiky | Fait | `/liste-jour` |
| [x] | Pages bénéfice par moto et par jour | Tsiky | Fait | `/benefice-moto`, `/benefice-jour` |
| [x] | Page des tournées les plus rentables par jour | Raissa | Fait | `/rentables` |
| [x] | Pages pannes, motos disponibles et taux de pannes | Raissa | Fait | `/pannes`, `/disponibles`, `/taux-pannes` |
| [x] | Page salaire journalier et paramétrage | Tsiky | Fait | `/salaires`, `/parametres` |
| [x] | Navigation entre les pages | Raissa | Fait | Menu dans `layout/header.php` |

## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Application testée de bout en bout avec le jeu de données | Binôme | Fait | 13 pages en HTTP 200, saisies valides et refusées, panne sur deux mois (12 % + 12 %), historique des salaires vérifié (voir README) |
| [x] | Dépôt propre : scripts SQL, schéma et README | Binôme | Fait | `create_tables.sql` rejouable (DROP TABLE IF EXISTS) ; `insert_data.sql`, `requetes.sql`, `docs/` vérifiés |
| [x] | README : installation, identifiants de test, répartition du travail | Binôme | Fait | Ajout de `cp config_sample.php config.php`, des identifiants de test, de la répartition et du dépannage |
| [ ] | Dernier commit poussé avant l'heure limite | | À faire | `git add -A && git commit && git push` ; si le push est refusé en HTTPS, utiliser un token personnel GitHub ou une clé SSH |
| [ ] | Les deux membres savent expliquer toutes les requêtes | | À faire | Révision commune de `sql/requetes.sql` et des modèles `app/models/` |

---

## Journal de bord

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| 14/12/2026 | Revue du projet, ajout de `sql/requetes.sql`, harmonisation du README et du TODO | Tests réels MySQL restant à exécuter | Tester l'application de bout en bout |
| 14/12/2026 | Tests de bout en bout (pages, saisies, pannes, salaires), `create_tables.sql` rendu rejouable, README complété | `insert_data.sql` seul n'est pas rejouable (à lancer après `create_tables.sql`) ; push GitHub à refaire | Commit, push, révision des requêtes à deux |
| | | | |