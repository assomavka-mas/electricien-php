<?php
/** @var array $page */
$others = array_filter(
    $GLOBALS['pages'],
    fn (array $p, string $slug) => ($p['template'] ?? '') === 'service' && $slug !== $page['slug'],
    ARRAY_FILTER_USE_BOTH
);
?>
<header class="page-header">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <ol>
                <li><a href="/">Accueil</a></li>
                <li><a href="/#services">Services</a></li>
                <li aria-current="page"><?= e($page['menu_label']) ?></li>
            </ol>
        </nav>
        <h1><?= e($page['h1']) ?></h1>
    </div>
</header>

<section class="section">
    <div class="container service-layout">
        <img class="service-image" src="<?= e(asset('/assets/img/' . $page['image'] . '.webp')) ?>" alt="<?= e($page['image_alt']) ?>" width="940" height="788" fetchpriority="high">
        <div class="prose">
<?php require ROOT_DIR . '/templates/services/' . $page['content'] . '.php'; ?>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container cta-inner">
        <p class="cta-text">Besoin d’un électricien en Charente ? Devis gratuit.</p>
        <div class="cta-actions">
            <a class="btn btn-yellow" href="/demande-un-devis/">Demander un devis</a>
            <a class="btn btn-light" href="tel:<?= e(config('phone')) ?>"><?= icon('phone') ?> <?= e(config('phone_display')) ?></a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title">Autres services</h2>
        <ul class="other-services">
<?php foreach ($others as $slug => $other): ?>
            <li><a href="<?= e(page_path($slug)) ?>"><?= e($other['menu_label']) ?></a></li>
<?php endforeach; ?>
        </ul>
    </div>
</section>
