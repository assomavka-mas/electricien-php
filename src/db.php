<?php
// Base de données SQLite (fichier storage/site.sqlite, hors Git) : articles du blog.
// Créée et remplie automatiquement au premier accès avec les articles d'origine (src/posts.php + templates/posts/).
// Les articles se modifient ensuite depuis l'administration commune (admin.figiko.com).
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }
    $file = storage_dir() . '/site.sqlite';
    $pdo = new PDO('sqlite:' . $file, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA journal_mode = WAL; PRAGMA busy_timeout = 3000;');
    // Mises à jour du schéma, numérotées, appliquées une seule fois et sans rien effacer.
    $version = (int) $pdo->query('PRAGMA user_version')->fetchColumn();
    $migrations = [
        1 => function (PDO $pdo) { // base neuve : table des articles et import des articles d'origine
            db_migrate($pdo);
            db_seed_posts($pdo);
        },
    ];
    foreach ($migrations as $target => $migrate) {
        if ($version < $target) {
            $pdo->beginTransaction();
            $migrate($pdo);
            $pdo->exec('PRAGMA user_version = ' . $target);
            $pdo->commit();
            $version = $target;
        }
    }
    @chmod($file, 0660);
    return $pdo;
}

/** Même structure que les autres sites gérés par l'administration commune. */
function db_migrate(PDO $pdo): void
{
    $pdo->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS posts (
            id           INTEGER PRIMARY KEY,
            slug         TEXT NOT NULL UNIQUE,
            h1           TEXT NOT NULL,
            title        TEXT NOT NULL DEFAULT '',
            description  TEXT NOT NULL DEFAULT '',
            excerpt      TEXT NOT NULL DEFAULT '',
            body         TEXT NOT NULL DEFAULT '',
            image        TEXT NOT NULL DEFAULT '',
            status       TEXT NOT NULL DEFAULT 'draft' CHECK (status IN ('draft', 'published')),
            published_at TEXT NOT NULL,
            updated_at   TEXT NOT NULL,
            old_urls     TEXT NOT NULL DEFAULT '',
            deleted_at   TEXT
        );
    SQL);
}

/** Importe les articles d'origine : métadonnées de src/posts.php, texte depuis templates/posts/. */
function db_seed_posts(PDO $pdo): void
{
    $insert = $pdo->prepare('INSERT OR IGNORE INTO posts
        (slug, h1, title, description, excerpt, body, image, status, published_at, updated_at, old_urls)
        VALUES (?, ?, ?, ?, ?, ?, ?, \'published\', ?, ?, ?)');
    foreach (require __DIR__ . '/posts.php' as $slug => $post) {
        $file = ROOT_DIR . '/templates/posts/' . $slug . '.php';
        if (!is_file($file)) {
            continue;
        }
        $insert->execute([
            $slug, $post['h1'], $post['title'], $post['description'], $post['excerpt'],
            trim((string) file_get_contents($file)), '/assets/img/' . $post['image'] . '.webp',
            $post['date'], $post['date'], implode("\n", $post['old_urls'] ?? []),
        ]);
    }
}

/** Articles publiés, du plus récent au plus ancien (hors corbeille, date de publication arrivée). */
function published_posts(): array
{
    $stmt = db()->prepare("SELECT * FROM posts WHERE status = 'published' AND deleted_at IS NULL AND published_at <= ?
        ORDER BY published_at DESC, id DESC");
    $stmt->execute([date('Y-m-d')]);
    $posts = [];
    foreach ($stmt->fetchAll() as $row) {
        $posts[$row['slug']] = post_from_row($row);
    }
    return $posts;
}

function post_from_row(array $row): array
{
    return [
        'id'          => (int) $row['id'],
        'h1'          => $row['h1'],
        'title'       => $row['title'] !== '' ? $row['title'] : $row['h1'] . ' | ' . config('brand'),
        'description' => $row['description'] !== '' ? $row['description'] : $row['excerpt'],
        'excerpt'     => $row['excerpt'],
        'date'        => $row['published_at'],
        'updated'     => substr($row['updated_at'], 0, 10),
        'image'       => $row['image'] !== '' ? $row['image'] : config('og_image'),
        'body'        => $row['body'],
        'old_urls'    => array_values(array_filter(explode("\n", $row['old_urls']))),
    ];
}

/** Paramètres de page communs à tous les articles : adresse /blog/<slug>/. */
function post_page(string $slug, array $post): array
{
    return $post + [
        'template' => 'post',
        'content'  => $slug,
        'schema'   => ['breadcrumb', 'article'],
        'crumbs'   => [['Blog', '/blog/'], [$post['h1'], null]],
        'og_type'  => 'article',
    ];
}

/** Texte d'un article prêt à afficher : le marqueur [video:ID] devient le lecteur YouTube. */
function render_body(string $html, string $title): string
{
    return preg_replace_callback(
        '#(?:<p>)?\[video:([\w-]{6,20})\](?:</p>)?#',
        fn (array $m) => video_embed($m[1], $title),
        $html
    );
}

function video_embed(string $id, string $title = 'Vidéo'): string
{
    $id = preg_replace('/[^\w-]/', '', $id);
    return '<div class="video" data-video="' . e($id) . '">'
        . '<a href="https://www.youtube.com/watch?v=' . e($id) . '" target="_blank" rel="noopener">'
        . '<img src="https://i.ytimg.com/vi/' . e($id) . '/hqdefault.jpg" alt="' . e($title) . '" width="480" height="360" loading="lazy">'
        . '<span class="video-play" aria-hidden="true"></span><span class="visually-hidden">Lire la vidéo sur YouTube</span></a></div>';
}

/** Largeur et hauteur d'une image du site (/assets/… ou /uploads/…), pour éviter les sauts de mise en page. */
function image_size(string $src): array
{
    $info = @getimagesize(ROOT_DIR . '/public' . strtok($src, '?'));
    return $info ? [$info[0], $info[1]] : [1200, 800];
}

/**
 * Aperçu préparé par l'administration commune : storage/previews/<jeton>.json, valable une heure.
 * Le jeton (32 caractères aléatoires) n'est connu que de la personne connectée à l'administration.
 */
function send_preview(string $token): void
{
    $file = storage_dir('previews') . '/' . $token . '.json';
    $data = is_file($file) && filemtime($file) > time() - 3600 ? json_decode((string) file_get_contents($file), true) : null;
    if (!is_array($data) || ($data['type'] ?? '') !== 'post' || !isset($data['slug'], $data['h1'])) {
        render('404', [
            'slug'        => 'apercu',
            'title'       => 'Aperçu expiré | ' . config('brand'),
            'description' => 'Cet aperçu a expiré : relancez-le depuis l’administration.',
            'noindex'     => true,
        ], 404);
        return;
    }
    header('Cache-Control: no-store');
    $status = (string) ($data['preview'] ?? 'unsaved');
    unset($data['type'], $data['preview']);
    render('post', post_page($data['slug'], post_from_row($data)) + ['slug' => 'blog/' . $data['slug'], 'noindex' => true, 'preview' => $status]);
}
