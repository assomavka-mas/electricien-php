<?php $page['h1'] = 'Blog : conseils d’électricien'; ?>
<?php require ROOT_DIR . '/templates/partials/page-header.php'; ?>

<section class="section">
    <div class="container">
        <p class="prose lead-text">Les conseils de William Aubert, électricien à Angoulême, pour une installation électrique sûre et conforme.</p>
        <ul class="post-grid">
<?php foreach ($GLOBALS['posts'] as $slug => $post): ?>
            <li>
                <article class="post-card">
                    <a href="/blog/<?= e($slug) ?>/" class="post-card-link">
                        <img src="<?= e(asset('/assets/img/' . $post['image'] . '.webp')) ?>" alt="" width="<?= $post['image_size'][0] ?>" height="<?= $post['image_size'][1] ?>" loading="lazy" decoding="async">
                        <div class="post-card-body">
                            <time datetime="<?= e($post['date']) ?>"><?= e(date_fr($post['date'])) ?></time>
                            <h2><?= e($post['h1']) ?></h2>
                            <p><?= e($post['excerpt']) ?></p>
                            <span class="post-more">Lire l’article</span>
                        </div>
                    </a>
                </article>
            </li>
<?php endforeach; ?>
        </ul>
    </div>
</section>
