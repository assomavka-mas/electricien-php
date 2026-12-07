<?php
// Liste des pages du site : l'adresse (sans barres) correspond à un gabarit dans templates/pages/.
// Les pages restantes du site WordPress seront ajoutées ici au fur et à mesure de la migration.
declare(strict_types=1);

return [
    '' => [
        'template'    => 'home',
        'title'       => 'Électricien à Angoulême et en Charente (16) | William Aubert',
        'description' => 'Électricien à Angoulême et en Charente : dépannage en urgence, remplacement de tableau, mise aux normes, installation de prises. Devis gratuit.',
        'schema'      => ['business', 'website'],
        'priority'    => '1.0',
    ],
];
