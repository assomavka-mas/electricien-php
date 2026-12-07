<header class="page-header">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <ol>
                <li><a href="/">Accueil</a></li>
                <li aria-current="page">FAQ</li>
            </ol>
        </nav>
        <h1>FAQ électricien : les questions les plus fréquentes</h1>
    </div>
</header>

<section class="section">
    <div class="container faq-layout">
        <div class="faq-list">
<?php foreach ($GLOBALS['faq'] as $i => $item): ?>
            <details class="faq-item"<?= $i === 0 ? ' open' : '' ?>>
                <summary><h2><?= e($item['q']) ?></h2></summary>
                <div class="faq-answer prose">
                    <?= $item['a'] ?>
                </div>
            </details>
<?php endforeach; ?>
        </div>
        <aside class="devis-aside">
            <div class="aside-card aside-urgent">
                <p class="aside-title">Vous n’avez pas trouvé votre réponse ?</p>
                <p>Posez votre question directement à William Aubert.</p>
                <a class="btn btn-light btn-block" href="tel:<?= e(config('phone')) ?>"><?= icon('phone') ?> <?= e(config('phone_display')) ?></a>
            </div>
            <div class="aside-card">
                <p class="aside-title">Besoin d’une intervention ?</p>
                <p>Dépannage, tableau électrique, prises, mise aux normes : devis gratuit en Charente.</p>
                <a class="btn btn-yellow btn-block" href="/demande-un-devis/">Demander un devis</a>
            </div>
        </aside>
    </div>
</section>
