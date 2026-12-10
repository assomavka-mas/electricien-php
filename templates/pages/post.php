<?php require ROOT_DIR . '/templates/partials/page-header.php'; ?>
<?php if (!empty($page['preview'])): ?>
<p class="preview-band"><strong>Aperçu</strong> — <?= match ($page['preview']) { 'published' => 'version publiée.', 'unsaved' => 'modifications pas encore enregistrées. Fermez cet onglet pour revenir à l’éditeur.', default => 'brouillon, invisible pour les visiteurs.' } ?></p>
<?php endif; ?>

<section class="section">
    <div class="container service-layout">
<?php [$img_w, $img_h] = image_size($page['image']); ?>
        <img class="service-image" src="<?= e(asset($page['image'])) ?>" alt="<?= e($page['h1']) ?>" width="<?= $img_w ?>" height="<?= $img_h ?>" fetchpriority="high">
        <article class="prose">
<?= render_body($page['body'], $page['h1']) ?>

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
