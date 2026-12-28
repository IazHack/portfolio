<?php
namespace App\Portfolio\Controller;

use App\Portfolio\Model\Repository\ProjetRepository;

class ControllerPortfolio
{
    public static function accueil(): void
    {
        self::afficherVue('accueil', 'Présentation');
    }

    public static function cv(): void
    {
        self::afficherVue('cv', 'CV et contact');
    }

    public static function projet(?string $id = null): void
    {
        $id ??= $_GET['id'] ?? '';
        $projet = is_string($id) ? ProjetRepository::get($id) : null;

        if ($projet === null) {
            self::erreur();
            return;
        }
        self::afficherVue('projet', $projet->titre, ['projet' => $projet]);
    }

    public static function erreur(): void
    {
        http_response_code(404);
        self::afficherVue('erreur', 'Page introuvable');
    }

    public static function url(string $action, string $id = ''): string
    {
        if (defined('EXPORT_STATIQUE')) {
            return ($action === 'accueil' ? 'index' : ($id ?: $action)) . '.html';
        }
        return 'index.php?action=' . $action . ($id ? '&id=' . rawurlencode($id) : '');
    }

    public static function ressource(string $chemin): string
    {
        return (defined('EXPORT_STATIQUE') ? '' : '../') . 'ressources/' . $chemin;
    }

    private static function afficherVue(string $vue, string $titre, array $params = []): void
    {
        extract($params);
        $projets = ProjetRepository::getAll();
        $pageActive = isset($projet) ? $projet->id : $vue;
        require __DIR__ . '/../view/view.php';
    }
}
