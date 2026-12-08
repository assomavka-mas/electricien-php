<?php
// Référencement : données structurées schema.org, plan du site et robots.txt.
declare(strict_types=1);

function schema_business(): array
{
    $address = config('address');
    $hours   = config('opening_hours');

    return [
        '@type'       => 'Electrician',
        '@id'         => url('/#business'),
        'name'        => config('owner') . ' – ' . config('brand'),
        'alternateName' => [config('site_name'), 'Électricien FiGiKO'],
        'description' => config('description'),
        'url'         => url('/'),
        'logo'        => url(config('logo')),
        'image'       => url(config('og_image')),
        'telephone'   => config('phone'),
        'email'       => config('email'),
        'priceRange'  => config('price_range'),
        'address'     => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $address['street'],
            'postalCode'      => $address['postal'],
            'addressLocality' => $address['city'],
            'addressRegion'   => $address['region'],
            'addressCountry'  => $address['country'],
        ],
        'geo' => [
            '@type'     => 'GeoCoordinates',
            'latitude'  => config('geo')['lat'],
            'longitude' => config('geo')['lng'],
        ],
        'openingHoursSpecification' => [[
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => $hours['days'],
            'opens'     => $hours['opens'],
            'closes'    => $hours['closes'],
        ]],
        'areaServed' => array_map(
            fn (string $place) => ['@type' => $place === 'Charente' ? 'AdministrativeArea' : 'City', 'name' => $place],
            config('area_served')
        ),
    ];
}

function schema_website(): array
{
    return [
        '@type'     => 'WebSite',
        '@id'       => url('/#website'),
        'url'       => url('/'),
        'name'      => config('site_name'),
        'inLanguage' => 'fr-FR',
        'publisher' => ['@id' => url('/#business')],
    ];
}

/** Fil d'Ariane : clé 'crumbs' de la page, sinon Accueil › Services › page (pages services). */
function breadcrumb_items(array $page): array
{
    $crumbs = $page['crumbs'] ?? [['Services', '/#services'], [$page['menu_label'] ?? $page['h1'], null]];
    return array_merge([['Accueil', '/']], $crumbs);
}

function schema_breadcrumb(array $page): array
{
    $items = array_map(
        fn (array $c) => [$c[0], url($c[1] ?? page_path($page['slug']))],
        breadcrumb_items($page)
    );
    return [
        '@type' => 'BreadcrumbList',
        'itemListElement' => array_map(
            fn (array $item, int $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $item[0], 'item' => $item[1]],
            $items,
            array_keys($items)
        ),
    ];
}

function schema_article(array $page): array
{
    return [
        '@type'            => 'BlogPosting',
        'headline'         => $page['h1'],
        'description'      => $page['description'],
        'image'            => url('/assets/img/' . $page['image'] . '.webp'),
        'datePublished'    => $page['date'],
        'dateModified'     => $page['updated'] ?? $page['date'],
        'inLanguage'       => 'fr-FR',
        'mainEntityOfPage' => url(page_path($page['slug'])),
        'author'           => ['@type' => 'Person', 'name' => config('owner')],
        'publisher'        => ['@type' => 'Organization', 'name' => config('brand'), 'logo' => url(config('logo'))],
    ];
}

function schema_service(array $page): array
{
    return [
        '@type'       => 'Service',
        'name'        => $page['menu_label'],
        'serviceType' => $page['menu_label'],
        'description' => $page['description'],
        'url'         => url(page_path($page['slug'])),
        'image'       => url('/assets/img/' . $page['image'] . '.webp'),
        'provider'    => schema_business(),
        'areaServed'  => ['@type' => 'AdministrativeArea', 'name' => 'Charente'],
    ];
}

function schema_faq(): array
{
    return [
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(fn (array $item) => [
            '@type'          => 'Question',
            'name'           => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => trim(preg_replace('/\s+/', ' ', strip_tags($item['a']))),
            ],
        ], $GLOBALS['faq']),
    ];
}

/** Bloc JSON-LD pour les types demandés par la page (clé 'schema' dans pages.php). */
function schema_json(array $page): string
{
    $graph = [];
    foreach ($page['schema'] ?? [] as $type) {
        $graph[] = match ($type) {
            'business'   => schema_business(),
            'website'    => schema_website(),
            'breadcrumb' => schema_breadcrumb($page),
            'service'    => schema_service($page),
            'faq'        => schema_faq(),
            'article'    => schema_article($page),
        };
    }
    if (!$graph) {
        return '';
    }
    $json = json_encode(
        ['@context' => 'https://schema.org', '@graph' => $graph],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_PRETTY_PRINT
    );
    return '<script type="application/ld+json">' . "\n" . $json . "\n</script>\n";
}

function send_sitemap(): void
{
    header('Content-Type: application/xml; charset=UTF-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
    foreach ($GLOBALS['pages'] as $slug => $page) {
        if (!empty($page['noindex'])) {
            continue;
        }
        // Date de modification : fichier du texte (service, article) ou, à défaut, gabarit de la page.
        $file = match ($page['template']) {
            'service' => ROOT_DIR . '/templates/services/' . $page['content'] . '.php',
            'post'    => ROOT_DIR . '/templates/posts/' . $page['content'] . '.php',
            'faq'     => ROOT_DIR . '/src/faq.php',
            default   => ROOT_DIR . '/templates/pages/' . $page['template'] . '.php',
        };
        echo "  <url>\n";
        echo '    <loc>', e(url(page_path((string) $slug))), "</loc>\n";
        echo '    <lastmod>', date('Y-m-d', filemtime($file)), "</lastmod>\n";
        echo '    <priority>', e($page['priority'] ?? '0.7'), "</priority>\n";
        echo "  </url>\n";
    }
    echo '</urlset>', "\n";
}

function send_robots(): void
{
    header('Content-Type: text/plain; charset=UTF-8');
    echo "User-agent: *\n";
    if (!is_indexable()) {
        // Version de test : rien ne doit être exploré ni indexé avant la mise en ligne officielle.
        echo "Disallow: /\n";
        return;
    }
    echo "Allow: /\n\n";
    echo 'Sitemap: ', url('/sitemap.xml'), "\n";
}
