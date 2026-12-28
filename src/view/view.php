<?php
/**
 * @var string $titre;
 * @var string $pageActive;
 * @var Projet[] $projets;
 * @var string $vue;
 */
use App\Portfolio\Controller\ControllerPortfolio;
use App\Portfolio\Model\DataObject\Projet;
$h = fn(string $s): string => htmlspecialchars($s);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $h($titre) ?> | Isaac Crispini</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@600&family=Source+Sans+3:wght@400;600&display=swap">
    <link rel="stylesheet" href="<?= ControllerPortfolio::ressource('css/style.css') ?>">
</head>
<a class="retour-haut" href="#top" aria-label="Remonter en haut de la page">↑</a>
<script>
    const fleche = document.querySelector('.retour-haut');

    function afficherFleche() {
        fleche.classList.toggle('visible', window.scrollY >= 300);
    }

    window.addEventListener('scroll', afficherFleche);
    afficherFleche();
</script>
<body>
<header>
    <a class="nom" href="<?= ControllerPortfolio::url('accueil') ?>">Isaac Crispini</a>
    <nav>
        <a href="<?= ControllerPortfolio::url('accueil') ?>" <?= $pageActive === 'accueil' ? 'aria-current="page"' : '' ?>>Présentation</a>

        <details class="menu">
            <summary class="<?= isset($projet) ? 'actif' : '' ?>">Projets</summary>
            <div class="sous-menu">
                <?php foreach ($projets as $p): ?>
                    <a href="<?= $h(ControllerPortfolio::url('projet', $p->id)) ?>" <?= $pageActive === $p->id ? 'aria-current="page"' : '' ?>><?= $h($p->titre) ?></a>
                <?php endforeach; ?>
            </div>
        </details>

        <a href="<?= ControllerPortfolio::url('cv') ?>" <?= $pageActive === 'cv' ? 'aria-current="page"' : '' ?>>CV et contact</a>
    </nav>
</header>
<main>
    <?php require __DIR__ . '/' . $vue . '.php'; ?>
</main>
</body>
</html>