<?php
use App\Portfolio\Controller\ControllerPortfolio;
use App\Portfolio\Lib\Psr4AutoloaderClass;

require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';
$loader = new Psr4AutoloaderClass();
$loader->register();
$loader->addNamespace('App\Portfolio', __DIR__ . '/../src');

$action = $_GET['action'] ?? 'accueil';

if (in_array($action, get_class_methods(ControllerPortfolio::class))) {
    ControllerPortfolio::$action();
} else {
    ControllerPortfolio::erreur();
}