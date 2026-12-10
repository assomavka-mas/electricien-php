<?php
// Point de départ commun : configuration, fonctions utilitaires et routage.
declare(strict_types=1);

const ROOT_DIR = __DIR__ . '/..';

$GLOBALS['config']    = require __DIR__ . '/config.php';
$GLOBALS['pages']     = require __DIR__ . '/pages.php';
$GLOBALS['redirects'] = require __DIR__ . '/redirects.php';
$GLOBALS['faq']       = require __DIR__ . '/faq.php';

require __DIR__ . '/seo.php';
require __DIR__ . '/form.php';
require __DIR__ . '/db.php';

// Articles du blog (base storage/site.sqlite, modifiables depuis l'administration commune) :
// chaque article devient une page /blog/<slug>/ ; ses anciennes adresses redirigent vers elle.
$GLOBALS['posts'] = published_posts();
foreach ($GLOBALS['posts'] as $post_slug => $post) {
    $GLOBALS['pages']['blog/' . $post_slug] = post_page($post_slug, $post);
    // Anciennes adresses : celles de WordPress (/<ancienne>/) et celles d'un article renommé (/blog/<ancienne>/).
    foreach ($post['old_urls'] as $old) {
        $GLOBALS['redirects'][$old] ??= '/blog/' . $post_slug . '/';
        $GLOBALS['redirects']['blog/' . $old] ??= '/blog/' . $post_slug . '/';
    }
}

function config(string $key): mixed
{
    return $GLOBALS['config'][$key] ?? null;
}

/** Le site peut-il être indexé ? Uniquement sur le domaine de production (voir config.php). */
function is_indexable(): bool
{
    if (getenv('SITE_NOINDEX')) {
        return false;
    }
    $host = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
    return $host === config('production_host');
}

/** Échappe une valeur pour l'afficher dans du HTML. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Adresse absolue d'une page, ex. url('/faq/'). */
function url(string $path = '/'): string
{
    return config('base_url') . $path;
}

/** Chemin d'un fichier statique avec sa date de modification, pour vider le cache du navigateur après une mise à jour. */
function asset(string $path): string
{
    $file = ROOT_DIR . '/public' . $path;
    return is_file($file) ? $path . '?v=' . filemtime($file) : $path;
}

/** Date AAAA-MM-JJ en toutes lettres, ex. « 26 octobre 2024 ». */
function date_fr(string $date): string
{
    $months = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    [$y, $m, $d] = array_map('intval', explode('-', $date));
    return $d . ' ' . $months[$m - 1] . ' ' . $y;
}

/** Chemin public d'une page à partir de sa clé dans pages.php. */
function page_path(string $slug): string
{
    return $slug === '' ? '/' : '/' . $slug . '/';
}

function render(string $template, array $page, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    $content_template = ROOT_DIR . '/templates/pages/' . $template . '.php';
    require ROOT_DIR . '/templates/layout.php';
}

function redirect(string $location, int $status = 301): void
{
    header('Location: ' . $location, true, $status);
}

function dispatch(string $path): void
{
    $path = '/' . ltrim(rawurldecode($path), '/');

    if (!is_indexable()) {
        header('X-Robots-Tag: noindex, nofollow');
    }

    if ($path === '/sitemap.xml') {
        send_sitemap();
        return;
    }
    if ($path === '/robots.txt') {
        send_robots();
        return;
    }

    // L'administration est commune aux sites de William : admin.figiko.com.
    if ($path === '/admin' || str_starts_with($path, '/admin/')) {
        redirect(config('admin_url'), 302);
        return;
    }
    // Aperçu d'un article envoyé par l'administration commune (admin.figiko.com).
    if (preg_match('#^/apercu/([a-f0-9]{32})/$#', $path, $m)) {
        send_preview($m[1]);
        return;
    }

    $slug = trim($path, '/');

    if ($slug === 'index.php') {
        redirect('/');
        return;
    }
    if (isset($GLOBALS['redirects'][$slug])) {
        redirect($GLOBALS['redirects'][$slug]);
        return;
    }

    if (isset($GLOBALS['pages'][$slug])) {
        // Une seule adresse par page, avec la barre finale comme sur l'ancien site WordPress.
        if ($path !== page_path($slug)) {
            redirect(page_path($slug));
            return;
        }
        $page = $GLOBALS['pages'][$slug] + ['slug' => $slug];
        // Page avec traitement (formulaire) : le gestionnaire peut répondre lui-même (redirection).
        if (isset($page['handler'])) {
            $page['form'] = ($page['handler'])($page);
            if ($page['form'] === null) {
                return;
            }
        }
        render($page['template'], $page, http_response_code() ?: 200);
        return;
    }

    render('404', [
        'slug'        => $slug,
        'title'       => 'Page introuvable | ' . config('brand'),
        'description' => "Cette page n'existe pas ou a été déplacée.",
        'noindex'     => true,
    ], 404);
}
