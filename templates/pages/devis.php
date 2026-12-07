<?php
/** @var array $page */
$form   = $page['form'];
$v      = $form['values'];
$errors = $form['errors'];

// Attributs d'accessibilité d'un champ : état d'erreur et lien vers le message.
$field = function (string $name) use ($errors): string {
    return isset($errors[$name]) ? ' aria-invalid="true" aria-describedby="err-' . $name . '"' : '';
};
$error = function (string $name) use ($errors): string {
    return isset($errors[$name]) ? '<p class="field-error" id="err-' . $name . '">' . e($errors[$name]) . '</p>' : '';
};
?>
<header class="page-header">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <ol>
                <li><a href="/">Accueil</a></li>
                <li aria-current="page">Demande de devis</li>
            </ol>
        </nav>
        <h1>Demande de devis gratuit</h1>
    </div>
</header>

<section class="section">
    <div class="container devis-layout">
        <div>
            <p class="prose lead-text">Décrivez votre besoin : William Aubert, électricien en Charente, vous recontacte rapidement pour fixer un rendez-vous et établir votre devis.</p>

<?php if ($errors): ?>
            <div class="form-alert" role="alert" tabindex="-1" id="form-alert">
                <?= isset($errors['form']) ? e($errors['form']) : 'Le formulaire contient des erreurs : merci de vérifier les champs indiqués.' ?>
            </div>
<?php endif; ?>

            <form class="quote-form" method="post" action="/demande-un-devis/" novalidate>
                <input type="hidden" name="token" value="<?= e($form['token']) ?>">
                <div class="hp-field" aria-hidden="true">
                    <label for="website">Ne pas remplir ce champ</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-row">
                    <div class="form-field">
                        <label for="name">Nom <span class="req" aria-hidden="true">*</span></label>
                        <input type="text" id="name" name="name" value="<?= e($v['name'] ?? '') ?>" maxlength="100" autocomplete="name" required<?= $field('name') ?>>
                        <?= $error('name') ?>
                    </div>
                    <div class="form-field">
                        <label for="phone">Téléphone</label>
                        <input type="tel" id="phone" name="phone" value="<?= e($v['phone'] ?? '') ?>" maxlength="30" autocomplete="tel" inputmode="tel"<?= $field('phone') ?>>
                        <?= $error('phone') ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-field">
                        <label for="email">E-mail <span class="req" aria-hidden="true">*</span></label>
                        <input type="email" id="email" name="email" value="<?= e($v['email'] ?? '') ?>" maxlength="150" autocomplete="email" required<?= $field('email') ?>>
                        <?= $error('email') ?>
                    </div>
                    <div class="form-field">
                        <label for="city">Commune</label>
                        <input type="text" id="city" name="city" value="<?= e($v['city'] ?? '') ?>" maxlength="100" autocomplete="address-level2" placeholder="ex. Angoulême">
                    </div>
                </div>

                <div class="form-field">
                    <label for="service">Type de prestation</label>
                    <select id="service" name="service">
                        <option value="">— Choisir —</option>
<?php foreach (QUOTE_SERVICES as $key => $label): ?>
                        <option value="<?= e($key) ?>"<?= ($v['service'] ?? '') === $key ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
                    </select>
                </div>

                <div class="form-field">
                    <label for="message">Votre demande <span class="req" aria-hidden="true">*</span></label>
                    <textarea id="message" name="message" rows="6" maxlength="3000" required<?= $field('message') ?>><?= e($v['message'] ?? '') ?></textarea>
                    <?= $error('message') ?>
                </div>

                <div class="form-field form-check">
                    <input type="checkbox" id="consent" name="consent" value="1"<?= !empty($v['consent']) ? ' checked' : '' ?> required<?= $field('consent') ?>>
                    <label for="consent">J’accepte que les informations saisies soient utilisées pour me recontacter au sujet de ma demande. Elles ne sont ni conservées sur le site ni transmises à des tiers (<a href="/politique-de-confidentialite/">politique de confidentialité</a>). <span class="req" aria-hidden="true">*</span></label>
                    <?= $error('consent') ?>
                </div>

                <p class="form-note"><span class="req" aria-hidden="true">*</span> Champs obligatoires</p>
                <button class="btn btn-yellow btn-lg" type="submit">Envoyer ma demande</button>
            </form>
        </div>

        <aside class="devis-aside">
            <div class="aside-card aside-urgent">
                <p class="aside-title">Une urgence ?</p>
                <p>Appelez directement :</p>
                <a class="btn btn-light btn-block" href="tel:<?= e(config('phone')) ?>"><?= icon('phone') ?> <?= e(config('phone_display')) ?></a>
            </div>
            <div class="aside-card">
                <p class="aside-title">Tarifs</p>
                <p>Frais de déplacement : <strong>49,50&nbsp;€ TTC</strong> (TVA 10&nbsp;% pour les particuliers), sur rendez-vous.</p>
                <p>Les travaux font systématiquement l’objet d’un devis gratuit.</p>
            </div>
            <div class="aside-card">
                <p class="aside-title">Électricien services de proximité</p>
                <p>Faites confiance à notre expertise en électricité pour vos dépannages d’urgence et tous vos travaux d’électricité. Intervention sur place rapidement ou sur rendez-vous, avec un devis systématique.</p>
            </div>
        </aside>
    </div>
</section>
