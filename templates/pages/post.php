<?php require ROOT_DIR . '/templates/partials/page-header.php'; ?>

<section class="section">
    <div class="container service-layout">
        <img class="service-image" src="<?= e(asset('/assets/img/' . $page['image'] . '.webp')) ?>" alt="<?= e($page['image_alt']) ?>" width="<?= $page['image_size'][0] ?>" height="<?= $page['image_size'][1] ?>" fetchpriority="high">
        <article class="prose">
<?php require ROOT_DIR . '/templates/posts/' . $page['content'] . '.php'; ?>
        </article>
    </div>
</section>

<section class="cta-band">
    <div class="container cta-inner">
        <p class="cta-text">Un projet électrique ? Devis gratuit en Charente.</p>
        <div class="cta-actions">
            <a class="btn btn-yellow" href="/demande-un-devis/">Demander un devis</a>
            <a class="btn btn-light" href="tel:<?= e(config('phone')) ?>"><?= icon('phone') ?> <?= e(config('phone_display')) ?></a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container center">
        <a class="btn btn-outline" href="/blog/">← Tous les articles</a>
    </div>
</section>
