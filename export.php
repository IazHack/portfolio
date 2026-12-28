<?php
use App\Portfolio\Controller\ControllerPortfolio;
use App\Portfolio\Model\Repository\ProjetRepository;

const EXPORT_STATIQUE = true;
ob_start();
require __DIR__ . '/web/index.php';
if (!is_dir(__DIR__ . '/docs')) mkdir(__DIR__ . '/docs');
file_put_contents(__DIR__ . '/docs/index.html', ob_get_clean());

$pages = ['cv' => fn() => ControllerPortfolio::cv()];
foreach (ProjetRepository::getAll() as $p) $pages[$p->id] = fn() => ControllerPortfolio::projet($p->id);
foreach ($pages as $nom => $afficher) {
    ob_start();
    $afficher();
    file_put_contents(__DIR__ . "/docs/$nom.html", ob_get_clean());
}

$fichiers = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/ressources', FilesystemIterator::SKIP_DOTS));
foreach ($fichiers as $f) {
    if ($f->getFilename() === '.htaccess') continue;
    $cible = __DIR__ . '/docs/' . substr($f->getPathname(), strlen(__DIR__) + 1);
    if (!is_dir(dirname($cible))) mkdir(dirname($cible), 0777, true);
    copy($f->getPathname(), $cible);
}