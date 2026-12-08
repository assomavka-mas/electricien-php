<?php
$address = config('address');
?>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <p class="footer-title"><?= e(config('owner')) ?> – <?= e(config('brand')) ?></p>
                <p>Artisan électricien à Angoulême et dans toute la Charente (16).</p>
                <p class="footer-insurance">Assurance responsabilité civile décennale : MAAF Assurances, contrat n° <?= e(config('legal')['policy']) ?>.</p>
            </div>
            <div>
                <p class="footer-title">Contact</p>
                <p>
                    <?= e($address['street']) ?><br>
                    <?= e($address['postal'] . ' ' . $address['city']) ?><br>
                    <a href="tel:<?= e(config('phone')) ?>"><?= e(config('phone_display')) ?></a><br>
                    <a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a>
                </p>
            </div>
            <div>
                <p class="footer-title">Horaires</p>
                <p><?= e(config('hours_days')) ?><br><?= e(config('hours_time')) ?></p>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>© <?= date('Y') ?> <?= e(config('owner')) ?> · Site réalisé par <?= e(config('site_author')) ?></p>
            <ul>
                <li><a href="/mentions-legales/">Mentions légales</a></li>
                <li><a href="/politique-de-confidentialite/">Politique de confidentialité</a></li>
            </ul>
        </div>
    </footer>
