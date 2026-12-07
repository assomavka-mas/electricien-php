<?php
require_once __DIR__ . '/icons.php';

$menu = [
    '/'                  => 'Accueil',
    '/demande-un-devis/' => 'Demande de devis',
    '/#services'         => 'Services',
    '/faq/'              => 'FAQ',
    '/blog/'             => 'Blog',
];
$current = page_path($page['slug']);
?>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="/" aria-label="<?= e(config('brand')) ?> – accueil">
                <img src="<?= e(asset(config('logo'))) ?>" alt="" width="56" height="56">
                <span class="brand-text">Figiko <small>Électricien</small></span>
            </a>

            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-principal">
                <?= icon('menu') ?><span class="visually-hidden">Menu</span>
            </button>

            <nav class="main-nav" id="menu-principal" aria-label="Menu principal">
                <ul>
<?php foreach ($menu as $href => $label): ?>
                    <li><a href="<?= e($href) ?>"<?= $href === $current ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
<?php endforeach; ?>
                </ul>
                <a class="header-phone" href="tel:<?= e(config('phone')) ?>"><?= icon('phone') ?><?= e(config('phone_display')) ?></a>
            </nav>
        </div>
    </header>
