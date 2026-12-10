<?php

declare(strict_types=1);

namespace App\Services;

final class SeoService
{
    public static function baseOrigin(): string
    {
        try {
            $site = SiteService::sharedData();
            $override = rtrim(trim((string) ($site['settings']['seo_site_url'] ?? '')), '/');
            if ($override !== '') {
                return $override;
            }
        } catch (\Throwable $e) {
            // Ignore DB/cache errors when resolving fallback origin
        }

        $appConfig = require CONFIG_PATH . '/app.php';
        $configured = rtrim((string) ($appConfig['url'] ?? ''), '/');
        if ($configured !== '') {
            return $configured;
        }

        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
            || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443);
        $scheme = $https ? 'https' : 'http';
        $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');

        return $scheme . '://' . $host;
    }

    public static function absoluteUrl(string $path = '/'): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $origin = self::baseOrigin();
        $relative = url($path);
        $basePath = app_base_url();
        if ($basePath !== '' && str_ends_with($origin, $basePath) && str_starts_with($relative, $basePath)) {
            $relative = substr($relative, strlen($basePath)) ?: '/';
        }

        return $origin . $relative;
    }

    public static function buildMeta(array $data): array
    {
        $settings = $data['settings'] ?? [];
        $siteName = (string) ($settings['site_name'] ?? 'NexaQuare');
        $tagline = (string) ($settings['site_tagline'] ?? 'Silent Partner. Smart Solutions.');
        $defaultTitle = $siteName . ' - ' . $tagline;

        $title = trim((string) ($data['pageTitle'] ?? $defaultTitle));
        $description = trim((string) ($data['metaDescription'] ?? ($settings['hero_subtitle'] ?? '')));
        if ($description !== '' && mb_strlen($description) > 160) {
            $description = mb_substr($description, 0, 157) . '...';
        }

        $canonicalPath = (string) ($data['canonicalPath'] ?? ($data['currentPath'] ?? '/'));
        $canonicalUrl = self::absoluteUrl($canonicalPath);

        $defaultRobots = trim((string) ($settings['seo_default_robots'] ?? ''));
        if ($defaultRobots === '') {
            $defaultRobots = 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
        }
        $robots = (string) ($data['robots'] ?? $defaultRobots);
        $ogType = (string) ($data['ogType'] ?? 'website');

        $defaultOgImage = trim((string) ($settings['seo_default_og_image'] ?? ''));
        if ($defaultOgImage === '') {
            $defaultOgImage = (string) ($settings['site_logo'] ?? 'assets/images/cropped-Nexa_Quare_Logo-1-255x59.webp');
        }
        $rawImage = trim((string) ($data['ogImage'] ?? ''));
        if ($rawImage === '') {
            $rawImage = $defaultOgImage;
        }
        $ogImage = self::absoluteUrl($rawImage);

        return [
            'siteName' => $siteName,
            'title' => $title,
            'description' => $description,
            'canonical' => $canonicalUrl,
            'robots' => $robots,
            'ogType' => $ogType,
            'ogImage' => $ogImage,
            'twitterCard' => $ogType === 'article' ? 'summary_large_image' : 'summary',
            'publishedAt' => $data['publishedAt'] ?? null,
            'modifiedAt' => $data['modifiedAt'] ?? null,
            'author' => $data['author'] ?? null,
            'section' => $data['section'] ?? null,
        ];
    }

    public static function organizationSchema(array $settings): array
    {
        $siteName = (string) ($settings['site_name'] ?? 'NexaQuare');
        $logo = self::absoluteUrl((string) ($settings['site_logo'] ?? 'assets/images/cropped-Nexa_Quare_Logo-1-255x59.webp'));
        $origin = self::absoluteUrl('/');

        $knowsAboutRaw = trim((string) ($settings['seo_organization_knows_about'] ?? ''));
        $knowsAbout = $knowsAboutRaw !== ''
            ? array_values(array_filter(array_map('trim', explode(',', $knowsAboutRaw))))
            : [
                'White-Label Web Development',
                'Custom Software Engineering',
                'EduQuare School Management System',
                'IT Consulting and Infrastructure',
                'Data Analytics and Digital Solutions',
            ];

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => $origin . '#organization',
            'name' => $siteName,
            'url' => $origin,
            'logo' => $logo,
            'slogan' => (string) ($settings['site_tagline'] ?? 'Silent Partner. Smart Solutions.'),
            'description' => (string) ($settings['hero_subtitle'] ?? 'Reliable, scalable white-label IT solutions, digital engineering, and EduQuare school management software.'),
            'knowsAbout' => $knowsAbout,
        ];

        $email = trim((string) ($settings['contact_email'] ?? ''));
        $phone = trim((string) ($settings['contact_phone'] ?? ''));
        if ($email !== '' || $phone !== '') {
            $contact = [
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
            ];
            if ($email !== '') {
                $contact['email'] = $email;
            }
            if ($phone !== '') {
                $contact['telephone'] = $phone;
            }
            $schema['contactPoint'] = $contact;
        }

        $address = trim((string) ($settings['contact_address'] ?? ''));
        if ($address !== '') {
            $schema['address'] = [
                '@type' => 'PostalAddress',
                'streetAddress' => $address,
                'addressCountry' => 'IN',
            ];
        }

        return $schema;
    }

    public static function websiteSchema(array $settings): array
    {
        $siteName = (string) ($settings['site_name'] ?? 'NexaQuare');
        $origin = self::absoluteUrl('/');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $origin . '#website',
            'name' => $siteName,
            'url' => $origin,
            'publisher' => [
                '@id' => $origin . '#organization',
            ],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => self::absoluteUrl('/services') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    public static function breadcrumbSchema(array $items): array
    {
        $list = [];
        foreach (array_values($items) as $index => $item) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => (string) $item['name'],
                'item' => self::absoluteUrl((string) $item['path']),
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    public static function faqSchema(array $faqs): ?array
    {
        $entities = [];
        foreach ($faqs as $faq) {
            $q = trim((string) ($faq['question'] ?? ''));
            $a = trim(strip_tags((string) ($faq['answer'] ?? '')));
            if ($q !== '' && $a !== '') {
                $entities[] = [
                    '@type' => 'Question',
                    'name' => $q,
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $a,
                    ],
                ];
            }
        }

        if ($entities === []) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }

    public static function productSchema(array $product, array $plans = [], string $externalUrl = ''): array
    {
        $slug = (string) ($product['slug'] ?? 'eduquare');
        $name = (string) ($product['name'] ?? 'EduQuare');
        $description = trim(strip_tags((string) ($product['description'] ?? $product['summary'] ?? 'All-in-One School Management System powered by NexaQuare.')));
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => $name,
            'applicationCategory' => 'EducationalApplication',
            'operatingSystem' => 'Web',
            'description' => $description,
            'url' => self::absoluteUrl('/products/' . $slug),
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'NexaQuare',
            ],
        ];
        if ($externalUrl !== '') {
            $schema['sameAs'] = $externalUrl;
        }

        $offers = [];
        foreach ($plans as $plan) {
            $price = preg_replace('/[^0-9.]/', '', (string) ($plan['price'] ?? ''));
            if ($price !== '') {
                $offers[] = [
                    '@type' => 'Offer',
                    'name' => (string) ($plan['name'] ?? 'Plan'),
                    'price' => $price,
                    'priceCurrency' => 'INR',
                ];
            }
        }
        if ($offers !== []) {
            $schema['offers'] = $offers;
        }

        return $schema;
    }

    public static function servicesSchema(array $services): ?array
    {
        $items = [];
        foreach (array_values($services) as $idx => $svc) {
            $title = trim((string) ($svc['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $items[] = [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'item' => [
                    '@type' => 'Service',
                    'name' => $title,
                    'description' => trim(strip_tags((string) ($svc['summary'] ?? ''))),
                    'provider' => [
                        '@type' => 'Organization',
                        'name' => 'NexaQuare',
                    ],
                ],
            ];
        }

        if ($items === []) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'NexaQuare White-Label IT Services',
            'itemListElement' => $items,
        ];
    }

    public static function blogPostingSchema(array $post, array $settings): array
    {
        $origin = self::absoluteUrl('/');
        $postUrl = self::absoluteUrl('/blogs/' . ($post['slug'] ?? ''));
        $image = !empty($post['featured_image'])
            ? self::absoluteUrl((string) $post['featured_image'])
            : self::absoluteUrl((string) ($settings['site_logo'] ?? 'assets/images/cropped-Nexa_Quare_Logo-1-255x59.webp'));

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => (string) ($post['title'] ?? ''),
            'description' => trim(strip_tags((string) ($post['excerpt'] ?? ''))),
            'image' => $image,
            'url' => $postUrl,
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $postUrl,
            ],
            'author' => [
                '@type' => 'Organization',
                'name' => (string) ($post['author_name'] ?? ($settings['site_name'] ?? 'NexaQuare')),
            ],
            'publisher' => [
                '@id' => $origin . '#organization',
            ],
        ];

        if (!empty($post['published_at'])) {
            $schema['datePublished'] = date('c', strtotime((string) $post['published_at']));
        }
        if (!empty($post['updated_at'])) {
            $schema['dateModified'] = date('c', strtotime((string) $post['updated_at']));
        }
        if (!empty($post['category'])) {
            $schema['articleSection'] = (string) $post['category'];
        }

        return $schema;
    }
}
