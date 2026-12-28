<?php
/**
 * @var string $h;
 * @var Projet $projet;
 */
use App\Portfolio\Controller\ControllerPortfolio;
use App\Portfolio\Model\DataObject\Projet; ?>
<h1><?= $h($projet->titre) ?></h1>
<p class="periode"><?= $h($projet->periode) ?></p>
<section>
    <h2>Contexte</h2>
    <p><?= $h($projet->contexte) ?></p>
</section>
<section>
    <h2>Apprentissages</h2>
    <p><?= $h($projet->apprentissages) ?></p>
</section>
<figure>
    <?php if ($projet->trace): ?>
        <img src="<?= $h(ControllerPortfolio::ressource($projet->trace)) ?>" alt="Trace du projet <?= $h($projet->titre) ?>">
    <?php else: ?>
        <div class="vide"></div>
    <?php endif; ?>
    <figcaption><?= $h($projet->commentaire) ?></figcaption>
</figure>