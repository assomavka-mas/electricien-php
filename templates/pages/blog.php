<?php $page['h1'] = 'Blog : conseils d’électricien'; ?>
<?php require ROOT_DIR . '/templates/partials/page-header.php'; ?>

<section class="section">
    <div class="container">
        <p class="prose lead-text">Les conseils de William Aubert, électricien à Angoulême, pour une installation électrique sûre et conforme.</p>
        <ul class="post-grid">
<?php foreach ($GLOBALS['posts'] as $post_slug => $post): $slug = 'blog/' . $post_slug; ?>
            <li><?php require ROOT_DIR . '/templates/partials/post-card.php'; ?></li>
<?php endforeach; ?>
        </ul>
    </div>
</section>
