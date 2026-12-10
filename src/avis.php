<?php
// Avis clients affichés sur l'accueil, recopiés à la main sans modification du texte depuis :
// - le profil AlloVoisin de William : https://www.allovoisins.com/p/aubertevo
// - sa fiche Google (Aubert William électricité Angoulême).
// Pour ajouter un avis : copier un bloc. 'date' : AAAA-MM-JJ, ou AAAA-MM si Google n'indique que le mois.
// 'afficher' => false : l'avis est gardé ici mais n'apparaît pas sur le site (6 avis affichés, c'est l'idéal).
declare(strict_types=1);

return [
    'sources' => [
        'Google'     => ['note' => '5/5', 'nombre' => null, 'url' => 'https://maps.google.com/?cid=15480678696903613937'],
        'AlloVoisin' => ['note' => '5/5', 'nombre' => 7, 'url' => 'https://www.allovoisins.com/p/aubertevo'],
    ],
    'avis' => [
        ['nom' => 'Marie-Pierre P.', 'date' => '2026-01', 'source' => 'Google', 'sujet' => '', 'afficher' => true,
            'texte' => 'Je vous recommande vivement William Aubert, électricien. C’est une personne attentive et consciencieuse qui fait un excellent travail.'],
        ['nom' => 'Nathalie P.', 'date' => '2026-07-23', 'source' => 'AlloVoisin', 'sujet' => 'Installation électrique', 'afficher' => true,
            'texte' => 'Artisan réactif, travail soigneux pour une installation de ligne électrique, prises et appareils. Personne sympathique et arrangeante. Je recommande vivement.'],
        ['nom' => 'Tom — Easy&Clean', 'date' => '2026-05', 'source' => 'Google', 'sujet' => 'Partenaire de chantier', 'afficher' => true,
            'texte' => 'Artisan sérieux et professionnel, avec qui je collabore régulièrement sur différents chantiers. Travail de qualité, respect des délais et excellente communication.'],
        ['nom' => 'Danielle R.', 'date' => '2026-09-28', 'source' => 'AlloVoisin', 'sujet' => 'Installation électrique', 'afficher' => true,
            'texte' => 'Pro et pas cher. Je recommande.'],
        ['nom' => 'Thierry D.', 'date' => '2026-01', 'source' => 'Google', 'sujet' => '', 'afficher' => true,
            'texte' => 'William est très professionnel, intervention rapide et efficace. Je recommande fortement.'],
        ['nom' => 'Julie M.', 'date' => '2026-06-08', 'source' => 'AlloVoisin', 'sujet' => 'Installation électrique', 'afficher' => true,
            'texte' => 'J’étais très contente avec son travail et je lui contacterai sans délai si j’ai besoin d’une autre chose électrique.'],
        ['nom' => 'Habi S.', 'date' => '2026-08-10', 'source' => 'AlloVoisin', 'sujet' => 'Installation électrique', 'afficher' => false,
            'texte' => 'Top, merci beaucoup.'],
        ['nom' => 'Brigitte C.', 'date' => '2026-03-31', 'source' => 'AlloVoisin', 'sujet' => 'Installation électrique', 'afficher' => false,
            'texte' => 'Je suis très satisfaite du travail réalisé.'],
        ['nom' => 'Le Palace', 'date' => '', 'source' => '', 'sujet' => 'Restaurateur', 'afficher' => false,
            'texte' => 'Bon électricien dans la recherche de panne, intervention rapide pour pouvoir fonctionner pour ce service puis modification de l’installation le lendemain, au top ! Merci'],
    ],
];
