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

    // Pages services : même gabarit, contenu dans templates/services/<content>.php
    'recherche-de-panne-electrique' => [
        'template'    => 'service',
        'content'     => 'recherche-de-panne',
        'menu_label'  => 'Recherche de panne électrique',
        'h1'          => 'Recherche de panne électrique en Charente (16)',
        'image'       => 'page-recherche-de-panne',
        'image_alt'   => 'Électricien utilisant un multimètre pour une recherche de panne électrique',
        'title'       => 'Recherche de panne électrique à Angoulême et en Charente',
        'description' => 'Panne de courant en Charente ? William Aubert localise l’origine de la panne (surcharge, ligne rompue, appareil défectueux) et la répare. Devis gratuit.',
        'schema'      => ['breadcrumb', 'service'],
    ],
    'remplacement-tableau-electrique' => [
        'template'    => 'service',
        'content'     => 'remplacement-tableau-electrique',
        'menu_label'  => 'Remplacement tableau électrique',
        'h1'          => 'Installation et remplacement de tableau électrique en Charente (16)',
        'image'       => 'page-remplacement-tableau-electrique',
        'image_alt'   => 'Tableau électrique avec disjoncteurs remplacé par un électricien',
        'title'       => 'Remplacement de tableau électrique à Angoulême, Charente',
        'description' => 'Installation ou remplacement de tableau électrique en Charente : choix du modèle adapté, mise aux normes, intégration en GTL. Devis gratuit.',
        'schema'      => ['breadcrumb', 'service'],
    ],
    'tirage-et-remplacement-de-ligne-electrique' => [
        'template'    => 'service',
        'content'     => 'tirage-de-ligne-electrique',
        'menu_label'  => 'Tirage de ligne électrique',
        'h1'          => 'Tirage et remplacement de ligne électrique en Charente (16)',
        'image'       => 'page-tirage-de-ligne-electrique',
        'image_alt'   => 'Électricien contrôlant une ligne électrique avec un multimètre',
        'title'       => 'Tirage de ligne électrique à Angoulême et en Charente',
        'description' => 'Tirage et remplacement de lignes électriques en Charente : câblage sous gaine, remplacement de lignes usées, travaux conformes aux normes. Devis gratuit.',
        'schema'      => ['breadcrumb', 'service'],
    ],
    'installation-prises' => [
        'template'    => 'service',
        'content'     => 'installation-prises',
        'menu_label'  => 'Installation prises',
        'h1'          => 'Installation de prises électriques en Charente (16)',
        'image'       => 'page-installation-prises',
        'image_alt'   => 'Installation de prises électriques murales par un électricien',
        'title'       => 'Installation de prises électriques à Angoulême, Charente',
        'description' => 'Ajout et remplacement de prises et d’interrupteurs en Charente : conseils d’emplacement, prises spécialisées, mise aux normes. Devis gratuit.',
        'schema'      => ['breadcrumb', 'service'],
    ],
    'mise-en-conformite-de-vos-installations-electriques' => [
        'template'    => 'service',
        'content'     => 'mise-en-conformite',
        'menu_label'  => 'Mise en conformité',
        'h1'          => 'Mise en conformité et rénovation électrique en Charente (16)',
        'image'       => 'page-mise-en-conformite',
        'image_alt'   => 'Électricien vérifiant un tableau électrique lors d’une mise en conformité',
        'title'       => 'Mise en conformité électrique à Angoulême et en Charente',
        'description' => 'Mise en conformité et rénovation électrique de maisons, appartements et locaux professionnels en Charente. Pré-visite et devis gratuits.',
        'schema'      => ['breadcrumb', 'service'],
    ],

    'demande-un-devis' => [
        'template'    => 'devis',
        'handler'     => 'handle_quote_form',
        'title'       => 'Demande de devis électricien gratuit à Angoulême, Charente',
        'description' => 'Demandez un devis gratuit à William Aubert, électricien en Charente : dépannage, tableau électrique, prises, mise aux normes. Réponse rapide.',
        'priority'    => '0.9',
    ],
    'demande-un-devis/merci' => [
        'template'    => 'merci',
        'title'       => 'Demande envoyée | FiGiKO Électricien',
        'description' => 'Votre demande de devis a bien été envoyée.',
        'noindex'     => true,
    ],

    'faq' => [
        'template'    => 'faq',
        'title'       => 'FAQ électricien : vos questions sur l’électricité | Charente',
        'description' => 'Normes électriques, coupure de courant, fusibles, disjoncteurs, prises, tableau électrique : les réponses d’un électricien en Charente à vos questions.',
        'schema'      => ['faq'],
        'priority'    => '0.6',
    ],

    'blog' => [
        'template'    => 'blog',
        'title'       => 'Blog et conseils d’électricien | FiGiKO Électricien Charente',
        'description' => 'Conseils et articles de William Aubert, électricien à Angoulême : mise aux normes, prises électriques, sécurité et rénovation de votre installation.',
        'crumbs'      => [['Blog', null]],
        'schema'      => ['breadcrumb'],
        'priority'    => '0.6',
    ],

    // Pages légales : non indexées (sans intérêt pour la recherche), hors sitemap.
    'mentions-legales' => [
        'template'    => 'legal',
        'content'     => 'mentions-legales',
        'h1'          => 'Mentions légales',
        'title'       => 'Mentions légales | FiGiKO Électricien',
        'description' => 'Mentions légales du site de William Aubert, électricien à Garat (Charente) : éditeur, hébergement, assurances professionnelles.',
        'crumbs'      => [['Mentions légales', null]],
        'noindex'     => true,
    ],
    'politique-de-confidentialite' => [
        'template'    => 'legal',
        'content'     => 'politique-de-confidentialite',
        'h1'          => 'Politique de confidentialité',
        'title'       => 'Politique de confidentialité | FiGiKO Électricien',
        'description' => 'Données personnelles collectées par le formulaire de devis, durée de conservation, absence de cookies et exercice de vos droits.',
        'crumbs'      => [['Politique de confidentialité', null]],
        'noindex'     => true,
    ],
];
