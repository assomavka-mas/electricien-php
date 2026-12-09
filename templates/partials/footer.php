<?php
$address = config('address');
$social_labels = ['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'linkedin' => 'LinkedIn'];
$social = array_filter(config('social') ?? []);
$years  = config('since') && (int) config('since') < (int) date('Y') ? config('since') . '–' . date('Y') : date('Y');
?>
    <footer class="site-footer">
        <div class="footer-main">
        <div class="container footer-grid">
            <div class="footer-about">
                <p class="footer-name"><?= e(config('brand')) ?></p>
                <p class="footer-job">Artisan électricien · <?= e(config('owner')) ?></p>
                <p class="footer-insurance">Assurance décennale MAAF, contrat n° <?= e(config('legal')['policy']) ?></p>
<?php if ($social): ?>
                <ul class="footer-social" aria-label="Réseaux sociaux">
<?php foreach ($social as $network => $link): ?>
                    <li><a href="<?= e($link) ?>" target="_blank" rel="noopener me" aria-label="<?= e(config('owner')) ?> sur <?= e($social_labels[$network] ?? $network) ?>"><?= icon($network) ?></a></li>
<?php endforeach; ?>
                </ul>
<?php endif; ?>
                <a class="btn btn-yellow btn-footer" href="/demande-un-devis/">Demander un devis</a>
            </div>
            <nav aria-label="Services">
                <p class="footer-title">Services</p>
                <ul class="footer-links">
                    <li><a href="/recherche-de-panne-electrique/">Recherche de panne</a></li>
                    <li><a href="/remplacement-tableau-electrique/">Tableau électrique</a></li>
                    <li><a href="/tirage-et-remplacement-de-ligne-electrique/">Tirage de ligne</a></li>
                    <li><a href="/installation-prises/">Installation de prises</a></li>
                    <li><a href="/mise-en-conformite-de-vos-installations-electriques/">Mise en conformité</a></li>
                    <li><a href="/faq/">Questions fréquentes</a></li>
                </ul>
            </nav>
            <div>
                <p class="footer-title">Contact</p>
                <ul class="footer-contact">
                    <li><?= icon('phone') ?><a href="tel:<?= e(config('phone')) ?>"><?= e(config('phone_display')) ?></a></li>
                    <li><?= icon('mail') ?><a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a></li>
                    <li><?= icon('clock') ?><span><?= e(config('hours_days')) ?><br><?= e(config('hours_time')) ?></span></li>
                    <li><?= icon('map') ?><span><?= e($address['city']) ?> <?= e($address['postal']) ?><br>Interventions : Grand Angoulême et Charente</span></li>
                </ul>
            </div>
        </div>
        </div>
        <div class="container footer-bottom">
            <div class="footer-legal">
                <p>© <?= e($years) ?> <?= e(config('brand')) ?></p>
                <ul>
                    <li><a href="/mentions-legales/">Mentions légales</a></li>
                    <li><a href="/politique-de-confidentialite/">Confidentialité</a></li>
                </ul>
            </div>
            <p class="footer-credit">Conception et développement web — <a href="<?= e(config('site_author_url')) ?>" target="_blank" rel="noopener"><?= e(config('site_author')) ?></a></p>
        </div>
    </footer>
