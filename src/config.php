<?php
// Données de l'entreprise : utilisées dans les pages, le pied de page et les données structurées (schema.org).
declare(strict_types=1);

return [
    // Adresse publique du site, sans barre finale. Sur un sous-domaine de test, définir SITE_URL dans l'hébergement.
    'base_url'    => rtrim(getenv('SITE_URL') ?: 'https://electricien.figiko.fr', '/'),
    // Seul ce domaine est indexé par les moteurs de recherche ; toute autre adresse (sous-domaine de test,
    // ordinateur local) est automatiquement en « noindex ». SITE_NOINDEX=1 bloque aussi ce domaine.
    'production_host' => 'electricien.figiko.fr',
    'site_name'   => 'Électricien Grand Angoulême et Charente',
    'brand'       => 'Figiko Électricien',
    'owner'       => 'William Aubert',
    'description' => "Besoin d'un électricien qualifié ? William Aubert propose l'installation, la rénovation et le dépannage électrique pour particuliers et professionnels à Angoulême et en Charente. Devis gratuit.",

    'phone'         => '+33626425769',
    'phone_display' => '06 26 42 57 69',
    'email'         => 'william.aubert.evo@gmail.com',

    // Formulaire de devis : destinataire des demandes et adresse d'expédition.
    // Chez Hostinger, l'expéditeur doit être une boîte e-mail existante du domaine (à créer dans hPanel).
    'mail_to'   => getenv('MAIL_TO') ?: 'william.aubert.evo@gmail.com',
    'mail_from' => getenv('MAIL_FROM') ?: 'contact@figiko.fr',

    'address' => [
        'street'  => '10 Les Hauts de Neuillac',
        'postal'  => '16410',
        'city'    => 'Garat',
        'region'  => 'Charente',
        'country' => 'FR',
    ],
    'geo' => ['lat' => 45.617889612517466, 'lng' => 0.2661421741094301],

    // Jours au format schema.org, heures au format HH:MM.
    'opening_hours' => [
        'days'  => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
        'opens' => '07:00',
        'closes' => '20:00',
    ],
    // Mêmes horaires, en toutes lettres pour l'affichage (pied de page, accueil).
    'hours_days' => 'Du lundi au samedi',
    'hours_time' => 'de 7 h à 20 h',
    'area_served' => ['Angoulême', 'Soyaux', 'Cognac', 'Garat', 'GrandAngoulême', 'Charente'],
    'price_range' => '€',

    'logo'     => '/assets/img/logo-figiko-electricien.webp',
    'og_image' => '/assets/img/og-electricien-figiko.jpg',
];
