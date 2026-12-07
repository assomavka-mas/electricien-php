<?php $legal = config('legal'); ?>
<p>Cette page explique quelles données personnelles sont collectées sur le site <?= e(preg_replace('#^https?://#', '', config('base_url'))) ?>, pourquoi, et quels sont vos droits.</p>

<h2>Responsable du traitement</h2>
<p><?= e($legal['name']) ?> – <?= e($legal['status']) ?>, <?= e(config('address')['street']) ?>, <?= e(config('address')['postal'] . ' ' . config('address')['city']) ?>. Contact : <a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a>.</p>

<h2>Données collectées par le formulaire de devis</h2>
<p>Lorsque vous remplissez le <a href="/demande-un-devis/">formulaire de demande de devis</a>, nous recevons : votre nom, votre adresse e-mail, et si vous les indiquez, votre numéro de téléphone, votre commune, le type de prestation et le contenu de votre message.</p>
<ul>
    <li><strong>Finalité</strong> : répondre à votre demande, vous recontacter et établir un devis.</li>
    <li><strong>Base légale</strong> : votre consentement, donné en cochant la case du formulaire, et les mesures précontractuelles prises à votre demande.</li>
    <li><strong>Destinataire</strong> : uniquement <?= e($legal['name']) ?>. Vos données ne sont ni vendues, ni cédées, ni utilisées à des fins publicitaires.</li>
    <li><strong>Stockage</strong> : la demande est transmise par e-mail ; elle n’est pas enregistrée dans une base de données du site.</li>
    <li><strong>Durée de conservation</strong> : 3 ans à compter de notre dernier échange, sauf si un contrat est conclu (les documents commerciaux et comptables sont alors conservés pendant les durées prévues par la loi).</li>
</ul>

<h2>Protection contre les envois abusifs</h2>
<p>Pour limiter le spam, le site compte temporairement les envois du formulaire par connexion. L’adresse IP n’est pas conservée en clair : seule une empreinte chiffrée est utilisée, et elle est effacée automatiquement au bout de 2 heures.</p>

<h2>Cookies et mesure d’audience</h2>
<p>Ce site ne dépose <strong>aucun cookie</strong>, n’utilise <strong>aucun outil de statistiques</strong> ni de publicité, et ne charge aucun contenu de réseaux sociaux. Les polices de caractères sont hébergées sur le site lui-même. Le bouton « Voir sur Google Maps » ouvre simplement le site de Google, soumis à sa propre politique de confidentialité.</p>

<h2>Hébergement</h2>
<p>Le site est hébergé par <?= e(config('host')['name']) ?> (<?= e(config('host')['address']) ?>). Comme tout hébergeur, il peut enregistrer des journaux techniques de connexion (adresse IP, date, page consultée) nécessaires à la sécurité et au bon fonctionnement du serveur.</p>

<h2>Vos droits</h2>
<p>Conformément au Règlement général sur la protection des données (RGPD) et à la loi « Informatique et Libertés », vous disposez d’un droit d’accès, de rectification, d’effacement, de limitation, d’opposition et de portabilité de vos données, ainsi que du droit de retirer votre consentement à tout moment. Pour les exercer, écrivez à <a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a>.</p>
<p>Si vous estimez que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL : <a href="https://www.cnil.fr" rel="noopener">www.cnil.fr</a>.</p>

<p class="form-note">Dernière mise à jour : <?= e(date_fr(date('Y-m-d', filemtime(__FILE__)))) ?>.</p>
