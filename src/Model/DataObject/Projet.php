<?php
namespace App\Portfolio\Model\DataObject;

class Projet
{
    public function __construct(
        public readonly string $id,
        public readonly string $titre,
        public readonly string $periode,
        public readonly string $contexte,
        public readonly string $apprentissages,
        public readonly string $trace,
        public readonly string $commentaire
    ) {}
}
