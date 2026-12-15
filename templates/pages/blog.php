<?php $page['h1'] = 'Blog : conseils d’électricien'; ?>
<?php require ROOT_DIR . '/templates/partials/page-header.php'; ?>

<section class="section">
    <div class="container">
        <p class="prose lead-text">Les conseils de William Aubert, électricien à Angoulême, pour une installation électrique sûre et conforme.</p>
        <ul class="post-grid post-grid--featured">
<?php $i = 0; foreach ($GLOBALS['posts'] as $post_slug => $post): $slug = 'blog/' . $post_slug; $featured = $i === 0; ?>
            <li><?php require ROOT_DIR . '/templates/partials/post-card.php'; ?></li>
<?php $i++; endforeach; ?>
        </ul>
    </div>
</section>
