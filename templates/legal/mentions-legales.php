<?php
$legal   = config('legal');
$host    = config('host');
$address = config('address');
?>
<h2>Éditeur du site</h2>
<p>
    <strong><?= e($legal['name']) ?></strong> – <?= e($legal['status']) ?><br>
    Nom commercial : <?= e($legal['trade_name']) ?><br>
    <?= e($address['street']) ?>, <?= e($address['postal'] . ' ' . $address['city']) ?>, France<br>
    Téléphone : <a href="tel:<?= e(config('phone')) ?>"><?= e(config('phone_display')) ?></a><br>
    E-mail : <a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a>
</p>
<p>
    SIREN : <?= e($legal['siren']) ?> – SIRET : <?= e($legal['siret']) ?><br>
    <?= e($legal['register']) ?><br>
    Code APE : <?= e($legal['ape']) ?>
</p>
<p>Directeur de la publication : <?= e($legal['name']) ?>.</p>

<h2>Hébergement</h2>
<p>
    <?= e($host['name']) ?><br>
    <?= e($host['address']) ?><br>
    <a href="<?= e($host['url']) ?>" rel="noopener"><?= e(preg_replace('#^https?://#', '', $host['url'])) ?></a>
</p>

<h2>Assurances professionnelles</h2>
<p>Assurance de responsabilité civile professionnelle et de responsabilité civile décennale souscrite auprès de <strong><?= e($legal['insurer']) ?></strong>, contrat n° <?= e($legal['policy']) ?> (période de validité : année <?= e($legal['policy_year']) ?>). Couverture géographique : <?= e($legal['policy_area']) ?>.</p>

<h2>Médiation de la consommation</h2>
<?php if ($legal['mediator']): ?>
<p>Conformément aux articles L.611-1 et suivants du Code de la consommation, en cas de litige non résolu avec l’entreprise, le client consommateur peut recourir gratuitement au médiateur de la consommation suivant : <?= $legal['mediator'] ?></p>
<?php else: ?>
<p>Conformément aux articles L.611-1 et suivants du Code de la consommation, en cas de litige non résolu, le client consommateur peut recourir gratuitement à un médiateur de la consommation. Les coordonnées du médiateur seront précisées ici prochainement ; en attendant, elles peuvent être obtenues sur simple demande à <a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a>.</p>
<?php endif; ?>

<h2>Propriété intellectuelle</h2>
<p>Les textes, images, logos et éléments graphiques de ce site sont la propriété de <?= e($legal['name']) ?>, sauf mention contraire. Toute reproduction, même partielle, sans autorisation préalable est interdite.</p>

<h2>Données personnelles et cookies</h2>
<p>Ce site ne dépose aucun cookie et n’utilise aucun outil de mesure d’audience. Les informations transmises par le formulaire de devis sont traitées conformément à notre <a href="/politique-de-confidentialite/">politique de confidentialité</a>.</p>
