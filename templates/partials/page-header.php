<?php
/** @var array $page — bandeau de titre avec fil d'Ariane (clé 'crumbs' de la page). */
$crumbs = breadcrumb_items($page);
$last   = array_key_last($crumbs);
?>
<header class="page-header">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <ol>
<?php foreach ($crumbs as $i => [$label, $href]): ?>
<?php if ($i === $last): ?>
                <li aria-current="page"><?= e($label) ?></li>
<?php else: ?>
                <li><a href="<?= e($href) ?>"><?= e($label) ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
            </ol>
        </nav>
        <h1><?= e($page['h1']) ?></h1>
<?php if (!empty($page['date'])): ?>
        <p class="post-meta">Publié le <time datetime="<?= e($page['date']) ?>"><?= e(date_fr($page['date'])) ?></time> par <?= e(config('owner')) ?></p>
<?php endif; ?>
    </div>
</header>
