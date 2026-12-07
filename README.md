# electricien-php
Migration du site electricien.figiko.fr de WordPress Elementor vers une architecture PHP indépendante.

Site en PHP simple, sans base de données ni framework. Le design reprend celui du site Elementor
(couleurs, polices Oswald / Roboto / Oxygen, disposition des sections).

## Structure

```
public/            Racine web (seul dossier accessible depuis Internet)
  index.php        Contrôleur frontal : toutes les adresses passent par lui
  .htaccess        Réécriture d'adresses, HTTPS, en-têtes de sécurité, cache
  assets/          CSS, JS, polices (hébergées localement) et images WebP
src/
  config.php       Coordonnées de l'entreprise (téléphone, adresse, horaires…)
  pages.php        Liste des pages : adresse, gabarit, titre et description SEO
  redirects.php    Redirections 301 des anciennes adresses WordPress
  seo.php          Données structurées schema.org, sitemap.xml, robots.txt
  bootstrap.php    Fonctions communes et routage
templates/
  layout.php       Squelette HTML commun (balises meta, Open Graph)
  partials/        En-tête, pied de page, icônes SVG
  pages/           Une page = un fichier
```

## Ajouter une page

1. Créer `templates/pages/nom.php` avec le contenu.
2. Ajouter l'entrée dans `src/pages.php` (adresse, gabarit, titre, description).
3. La page apparaît automatiquement dans `/sitemap.xml`.

## Tester en local

```
php -S 127.0.0.1:8000 -t public public/index.php
```

Puis ouvrir http://127.0.0.1:8000/

## Mise en ligne (Hostinger)

- **Recommandé** : faire pointer la racine du (sous-)domaine sur le dossier `public/`.
- Sinon : envoyer tout le dépôt dans la racine du domaine ; le `.htaccess` à la racine
  redirige vers `public/` et bloque l'accès à `src/` et `templates/`.

## Formulaire de devis : configuration e-mail

Les demandes sont envoyées par la fonction `mail()` de PHP à `mail_to` (`src/config.php`).
Chez Hostinger, l'adresse d'expédition `mail_from` doit être **une boîte e-mail existante du domaine**
(à créer dans hPanel → E-mails), sinon les messages sont bloqués. Les deux adresses peuvent aussi être
définies par les variables `MAIL_TO` et `MAIL_FROM`.

Le dossier `storage/` (hors Git, inaccessible depuis Internet) contient la clé secrète des jetons,
créée automatiquement, et les compteurs anti-spam (adresses IP hachées, effacées après 2 h).
Aucune demande n'est enregistrée sur le serveur : elles partent uniquement par e-mail.

## Version de test et indexation

Seul le domaine `production_host` (`src/config.php`, electricien.figiko.fr) est indexable.
Sur toute autre adresse (sous-domaine de test, ordinateur local), le site se protège automatiquement :
`robots.txt` renvoie `Disallow: /`, chaque page porte `<meta name="robots" content="noindex">`
et l'en-tête HTTP `X-Robots-Tag: noindex, nofollow`. À la mise en ligne sur electricien.figiko.fr,
l'indexation s'active d'elle-même. `SITE_NOINDEX=1` permet de la bloquer aussi sur ce domaine.

Recommandé en plus : protéger le sous-domaine de test par mot de passe
(hPanel Hostinger → Sécurité → Protection par mot de passe des répertoires).

## Avancement de la migration

- [x] Socle : routage, gabarit, SEO technique (canonical, Open Graph, sitemap, robots, 404)
- [x] Données structurées `Electrician` (adresse, horaires, zone d'intervention)
- [x] Page d'accueil
- [x] Pages services (5) : fil d'Ariane, données structurées Service, appel à l'action, liens entre services
- [x] Protection de la version de test contre l'indexation
- [x] Demande de devis : formulaire envoyé par e-mail, anti-spam sans captcha (champ piège, délai minimum, jeton signé, 5 envois/heure/IP), page de remerciement
- [x] FAQ : 10 questions réécrites (l'ancien texte était copié d'un autre site), accordéon accessible, données structurées FAQPage — contenu dans `src/faq.php`
- [x] Blog : liste /blog/, 2 articles sous /blog/<slug>/ (données BlogPosting), redirections 301 des anciennes adresses, catégories et page « News&Conseils » — articles dans `src/posts.php` + `templates/posts/`
- [x] Mentions légales et politique de confidentialité (données dans `src/config.php`, clé `legal`) — reste à indiquer le médiateur de la consommation

## Chaque année

- Mettre à jour le numéro et l'année de l'attestation d'assurance (`src/config.php`, clé `legal`).
