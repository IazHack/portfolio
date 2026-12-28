<?php
namespace App\Portfolio\Model\Repository;

use App\Portfolio\Model\DataObject\Projet;

class ProjetRepository
{
    private $projets;

    /** @return Projet[] */
    public static function getAll(): array
    {
        if (!isset($projets)) {
            $projets = [
                new Projet(
                    'blackjack',
                    'Blackjack en Java',
                    'Semestres 1 et 2',
                    "Il s'agit d'un jeu de blackjack codé en Java, qui s'affiche directement dans 
                    le terminal. Le projet s'est déroulé dans le cadre du cours d'initiation au 
                    développement commencé au début de la première année. On nous a permis de commencer le 
                    travail sur un squelette de code afin de ne pas perdre de temps, mais nous avons tout 
                    de même dû le comprendre pour pouvoir l'utiliser durant le reste du projet.",
                    "J'ai pu apprendre le travail en équipe, car nous passions dans différents 
                    groupes en fonction des phases du projet, ainsi qu'une initiation avancée au 
                    développement, c'est-à-dire savoir mener à bien un projet avec ses propres outils, 
                    avant de continuer avec la qualité de développement, qui a ensuite pu être mise à 
                    profit lors de la seconde phase.",
                    'img/blackjack.png',
                    "Extrait du fonctionnement de Blackjack.java. Il met en lumière comment 
                    nous pouvons modéliser une application même sans utiliser d'interface graphique."),
                new Projet('mewhenimove',
                    'Jeu "mewhenimove"',
                    'Code Game Jam, semestre 2, 30 h',
                    "Il s'agit d'un jeu intitulé \"mewhenimove\", créé en équipe lors de la Code 
                    Game Jam 2026. Vous y contrôler une sorte de palet qui glisse dans la direction 
                    opposée à la souris, comme si on l'y envoyait. C'est une sorte de combinaison entre 
                    Angry Birds, un jeu de hockey ou de golf et un jeu d'exploration vu du dessus.",
                    "Ce jeu m'a permis d'approfondir mes connaissances en GameMaker Language 
                    ainsi que mes aptitudes à travailler en équipe sous des conditions assez rudes, car je 
                    me suis rendu compte d'à quel point 30h était peu pour conceptualiser et réaliser un 
                    jeu, et que celui-ci soit fun.",
                    'img/mewhenimove.png',
                    'Malgré les apparences (les graphismes on dû être faits en dernier), le 
                    gameplay est très fun et pourrait même, par la suite, donner lieu à des extensions.'),
                new Projet('dominion',
                    'Dominion Seaside en Java',
                    'Semestre 2',
                    "Il s'agit d'une adaptation du célèbre jeu de deck building Dominion en Java, 
                    JavaFX et FXML. Durant la phase 1, nous avons dû créer le code du jeu, et durant la 
                    phase 2, son interface graphique. Le projet se tenait dans le cadre du cours de 
                    développement orienté objet et de développement IHM (interface homme-machine).",
                    "Le projet se déroulait encore une fois en groupe. Il m'a permis de 
                    découvrir des fonctions que nous n'avions pas vu en cours, telles que les animations 
                    en JavaFX, ainsi que la conversion de règles plus complexes que celle d'un blackjack 
                    en code, ce qui nous a demandé plus d'efforts pour réussir à écrire du code de qualité.",
                    'img/dominion.png',
                    'Ceci est un extrait du code des noms des cartes que nous avons eu à créer 
                    pour le jeu.'),
            ];
        }
        return $projets;
    }

    public static function get(string $id): ?Projet
    {
        return array_find(self::getAll(), fn($projet) => $projet->id === $id);
    }
}
