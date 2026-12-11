<?php
// Données de l'entreprise : utilisées dans les pages, le pied de page et les données structurées (schema.org).
declare(strict_types=1);

return [
    // Adresse publique du site, sans barre finale. Sur un sous-domaine de test, définir SITE_URL dans l'hébergement.
    'base_url'    => rtrim(getenv('SITE_URL') ?: 'https://electricien.figiko.fr', '/'),
    // Seul ce domaine est indexé par les moteurs de recherche ; toute autre adresse (sous-domaine de test,
    // ordinateur local) est automatiquement en « noindex ». SITE_NOINDEX=1 bloque aussi ce domaine.
    'production_host' => 'electricien.figiko.fr',
    'admin_url'       => 'https://admin.figiko.com/electricien/', // administration commune des sites
    'site_name'   => 'Électricien Grand Angoulême et Charente',
    'brand'       => 'FiGiKO Électricien',
    'owner'       => 'William Aubert',
    'site_author' => 'Larysa MAS',
    'site_author_url' => 'https://www.linkedin.com/in/larysa-mas-b5730094/',
    // Année de lancement (© 2024–<année en cours>) et réseaux sociaux (icônes du pied de page, affichées si renseignées).
    'since'  => 2024,
    'social' => [
        'facebook'  => 'https://www.facebook.com/william.aubert.50/',
        'instagram' => '',
        'youtube'   => '',
        'linkedin'  => 'https://www.linkedin.com/in/aubert-william',
    ],
    'description' => "Besoin d'un électricien qualifié ? William Aubert propose l'installation, la rénovation et le dépannage électrique pour particuliers et professionnels à Angoulême et en Charente. Devis gratuit.",

    'phone'         => '+33626425769',
    'phone_display' => '06 26 42 57 69',
    'email'         => 'contact@figiko.fr',

    // Formulaire de devis : destinataire des demandes et adresse d'expédition.
    // Chez Hostinger, l'expéditeur doit être une boîte e-mail existante du domaine (à créer dans hPanel).
    'mail_to'   => getenv('MAIL_TO') ?: 'contact@figiko.fr',   // boîte Hostinger ; les redirections se règlent dans hPanel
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

    // Informations légales (attestation RNE et attestations d'assurance MAAF 2026).
    // À mettre à jour chaque année avec la nouvelle attestation d'assurance.
    'legal' => [
        'name'        => 'William Aubert',
        'status'      => 'Entrepreneur individuel (EI)',
        'trade_name'  => 'AUBERT évo',
        'siren'       => '984 874 750',
        'siret'       => '984 874 750 00016',
        'register'    => 'Registre national des entreprises (RNE), immatriculation du 23/02/2024',
        'ape'         => '4321A – Travaux d’installation électrique dans tous locaux',
        'insurer'     => 'MAAF Assurances SA, Chaban, 79180 Chauray',
        'policy'      => '116031560 Z 001',
        'policy_year' => '2026',
        'policy_area' => 'France et Principauté de Monaco',
        // Médiateur de la consommation : obligatoire pour les professionnels qui travaillent pour des particuliers.
        'mediator'    => null,
    ],
    'host' => [
        'name'    => 'Hostinger International Ltd',
        'address' => '61 Lordou Vironos Street, 6023 Larnaca, Chypre',
        'url'     => 'https://www.hostinger.fr',
    ],

    'logo'     => '/assets/img/logo-figiko-electricien.webp',
    'og_image' => '/assets/img/og-electricien-figiko.jpg',
];
