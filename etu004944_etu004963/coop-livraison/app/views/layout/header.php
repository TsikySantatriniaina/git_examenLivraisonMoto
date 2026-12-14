<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Coopérative de livraison') ?></title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="/" class="logo">Coop Moto</a>
                <ul class="menu">
                    <li><a href="/tournees">Tournées</a></li>
                    <li><a href="/liste-jour">Liste par jour</a></li>
                    <li><a href="/benefice-moto">Bénéfice / moto</a></li>
                    <li><a href="/benefice-jour">Bénéfice / jour</a></li>
                    <li><a href="/rentables">Plus rentables</a></li>
                    <li><a href="/pannes">Pannes</a></li>
                    <li><a href="/disponibles">Disponibles</a></li>
                    <li><a href="/taux-pannes">Taux de pannes</a></li>
                    <li><a href="/salaires">Salaires</a></li>
                    <li><a href="/parametres">Paramètres</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
