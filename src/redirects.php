<?php
// Redirections 301 des anciennes adresses WordPress vers les nouvelles.
// Format : 'ancienne-adresse' => '/nouvelle-adresse/'.
// Les anciennes adresses des articles sont déclarées dans posts.php (clé old_urls).
declare(strict_types=1);

return [
    // Page « News&Conseils » : doublon de la page Mise en conformité, remplacée par la liste des articles.
    'nos-conseils-et-astuces-electricite-electricien' => '/blog/',

    // Ancienne page WordPress (brouillon) de politique de confidentialité
    'privacy-policy' => '/politique-de-confidentialite/',

    // Anciennes catégories WordPress
    'category/blog'                            => '/blog/',
    'category/newsconseils'                    => '/blog/',
    'category/uncategorized'                   => '/blog/',
    'category/fitness'                         => '/blog/',
    'category/installation-prises'             => '/installation-prises/',
    'category/mise-en-conformite'              => '/mise-en-conformite-de-vos-installations-electriques/',
    'category/recherche-de-panne-electrique'   => '/recherche-de-panne-electrique/',
    'category/remplacement-tableau-electrique' => '/remplacement-tableau-electrique/',
    'category/tirage-de-ligne-electrique'      => '/tirage-et-remplacement-de-ligne-electrique/',
    'category/demande-un-devis'                => '/demande-un-devis/',

    // Anciens flux et pages techniques WordPress
    'feed'        => '/blog/',
    'comments/feed' => '/blog/',
];
