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
        'alternateName' => [config('site_name'), 'Electricien Figiko'],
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

/** Bloc JSON-LD pour les types demandés par la page (clé 'schema' dans pages.php). */
function schema_json(array $page): string
{
    $graph = [];
    foreach ($page['schema'] ?? [] as $type) {
        $graph[] = match ($type) {
            'business' => schema_business(),
            'website'  => schema_website(),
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
        $file = ROOT_DIR . '/templates/pages/' . $page['template'] . '.php';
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
    echo "Allow: /\n\n";
    echo 'Sitemap: ', url('/sitemap.xml'), "\n";
}
