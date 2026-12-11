<?php
$services = [
    ['/installation-prises/', 'Installation prises', 'installation-prises', 'Installation de prises électriques par un électricien en Charente'],
    ['/remplacement-tableau-electrique/', 'Remplacement tableau électrique', 'remplacement-tableau-electrique', 'Remplacement de tableau électrique à Angoulême'],
    ['/mise-en-conformite-de-vos-installations-electriques/', 'Mise en conformité', 'mise-en-conformite', 'Mise en conformité d’une installation électrique'],
    ['/recherche-de-panne-electrique/', 'Recherche de panne électrique', 'recherche-de-panne', 'Électricien mesurant une installation pour une recherche de panne'],
    ['/tirage-et-remplacement-de-ligne-electrique/', 'Tirage de ligne électrique', 'tirage-de-ligne-electrique', 'Tirage et remplacement de ligne électrique'],
    ['/blog/', 'Blog', 'conseils-electricien', 'Conseils et astuces d’un électricien'],
];
$address = config('address');
$maps_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address['street'] . ', ' . $address['postal'] . ' ' . $address['city']);
?>
<section class="hero bg-section" style="--bg: url('<?= e(asset('/assets/img/hero-electricien-charente.webp')) ?>')">
    <div class="container narrow">
        <p class="hero-kicker">Professionnel certifié et expérimenté</p>
        <p class="hero-name">William Aubert<span>Qualité électricité</span></p>
        <a class="btn btn-yellow btn-lg" href="/demande-un-devis/">Contactez-moi !</a>
        <h1 class="hero-title">Électricien en Charente : dépannage, installation et rénovation électrique</h1>
    </div>
</section>

<section class="section" id="services">
    <div class="container">
        <h2 class="section-title">Services proposés</h2>
        <ul class="service-grid">
<?php foreach ($services as [$href, $label, $img, $alt]): ?>
            <li>
                <a class="service-card" href="<?= e($href) ?>">
                    <img src="<?= e(asset('/assets/img/' . $img . '.webp')) ?>" alt="<?= e($alt) ?>" width="640" height="537" loading="lazy" decoding="async">
                    <span><?= e($label) ?></span>
                </a>
            </li>
<?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="section section-green">
    <div class="container">
        <h2 class="section-title">J’effectue de nombreuses prestations comme :</h2>
        <div class="prose-strong">
            <p>Vous êtes à la recherche d’un électricien pour une intervention chez vous ? Quelle que soit l’intervention à réaliser, William Aubert est disponible à proximité de chez vous pour des travaux d’urgence, des projets d’envergure ou plus modestes.</p>
            <p>Besoin d’un électricien fiable en Charente (16) ? J’interviens rapidement à Angoulême, Cognac, Soyaux et dans tout le département pour tous vos travaux électriques : dépannage en urgence, installation de tableaux électriques, rénovation, mise aux normes et recherche de pannes.</p>
            <p>Artisan électricien indépendant, je vous propose un service personnalisé, transparent et efficace. Devis gratuit et intervention rapide, du lundi au samedi de 7 h à 20 h. Votre sécurité et votre satisfaction sont ma priorité.</p>
            <p>Contactez-moi dès maintenant pour un dépannage électrique, une installation ou un conseil !</p>
        </div>
        <div class="two-lists">
            <ul>
                <li>La pose d’un disjoncteur.</li>
                <li>L’installation de prises électriques.</li>
                <li>La rénovation électrique de votre habitation ou sa remise aux normes.</li>
            </ul>
            <ul>
                <li>La maintenance des équipements électriques.</li>
                <li>Pose d’un luminaire.</li>
                <li>Changement d’ampoule.</li>
                <li>Le tirage de lignes hautes et basses tensions.</li>
            </ul>
        </div>
    </div>
</section>

<section class="urgence bg-section" style="--bg: url('<?= e(asset('/assets/img/depannage-urgence.webp')) ?>')">
    <div class="container urgence-inner">
        <h2 class="urgence-title">Électricien Charente (16) <span>Dépannage d’électricité en urgence</span></h2>
        <hr>
        <p>Un artisan électricien en Charente en qui vous pouvez avoir confiance.</p>
        <p>Notre entreprise d’électricité mise sur la qualité de ses services et sur la transparence des prix.</p>
        <p>Véritable artisan électricien fiable &amp; honnête dès 60&nbsp;€.</p>
        <a class="btn btn-yellow" href="/demande-un-devis/">Demander un devis</a>
    </div>
</section>

<section class="section" id="contact">
    <div class="container">
        <h2 class="section-title">Intervention sur Angoulême !</h2>
        <div class="contact-grid">
            <div class="zone-card">
                <p class="zone-title">Zone d’intervention</p>
                <p>Angoulême, Soyaux, Garat, Cognac et l’ensemble de la Charente (16).</p>
                <a class="btn btn-outline" href="<?= e($maps_url) ?>" target="_blank" rel="noopener">Voir sur Google Maps</a>
            </div>
            <ul class="contact-list">
                <li><?= icon('map') ?><span><?= e($address['street']) ?><br><?= e($address['postal'] . ' ' . $address['city']) ?></span></li>
                <li><?= icon('phone') ?><a href="tel:<?= e(config('phone')) ?>"><?= e(config('phone_display')) ?></a></li>
                <li><?= icon('mail') ?><a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a></li>
                <li><?= icon('clock') ?><span><?= e(config('hours_days') . ', ' . config('hours_time')) ?></span></li>
            </ul>
        </div>
    </div>
</section>

<?php
$avis = require ROOT_DIR . '/src/avis.php';
// Date d'un avis : « 23 juillet 2026 », ou « janvier 2026 » quand seul le mois est connu (Google).
$avis_date = function (string $date): string {
    if (preg_match('/^\d{4}-\d{2}$/', $date)) {
        return preg_replace('/^\d+ /', '', date_fr($date . '-01'));
    }
    return $date !== '' ? date_fr($date) : '';
};
?>
<section class="avis bg-section" style="--bg: url('<?= e(asset('/assets/img/avis-clients.webp')) ?>')" aria-labelledby="avis-titre">
    <div class="container">
        <h2 class="section-title" id="avis-titre">Avis clients</h2>
        <p class="avis-resume"><span class="stars" aria-hidden="true">★★★★★</span>
<?php $parts = []; foreach ($avis['sources'] as $name => $src) {
    $parts[] = '<strong>' . e($src['note']) . '</strong> sur ' . e($name) . ($src['nombre'] ? ' (' . (int) $src['nombre'] . ' avis)' : '');
} ?>
            <?= implode(' · ', $parts) ?></p>
        <div class="avis-carousel" data-carousel>
            <button type="button" class="avis-arrow avis-prev" data-dir="-1" aria-label="Avis précédents">‹</button>
            <ul class="avis-list" tabindex="0" aria-label="Avis clients, faire défiler">
<?php foreach (array_filter($avis['avis'], fn ($a) => $a['afficher']) as $a):
    $meta = array_filter([$a['sujet'], $avis_date($a['date']), $a['source'] !== '' ? 'avis ' . $a['source'] : '']); ?>
            <li>
                <figure class="avis-card">
                    <span class="stars" role="img" aria-label="5 étoiles sur 5">★★★★★</span>
                    <blockquote><p><?= e($a['texte']) ?></p></blockquote>
                    <figcaption>
                        <span class="avis-name"><?= e($a['nom']) ?></span>
                        <span class="avis-meta"><?= e(implode(' · ', $meta)) ?></span>
                    </figcaption>
                </figure>
            </li>
<?php endforeach; ?>
            </ul>
            <button type="button" class="avis-arrow avis-next" data-dir="1" aria-label="Avis suivants">›</button>
        </div>
        <p class="avis-links">
<?php foreach ($avis['sources'] as $name => $src): ?>
            <a class="btn btn-yellow" href="<?= e($src['url']) ?>" target="_blank" rel="noopener">Voir les avis <?= e($name) ?></a>
<?php endforeach; ?>
        </p>
    </div>
</section>
