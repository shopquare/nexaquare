<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\BlogPostModel;
use App\Models\FaqModel;
use App\Models\ProductModel;
use App\Models\ServiceModel;
use App\Services\SeoService;
use App\Services\SiteService;
use Core\Controller;
use Core\Response;

final class SeoController extends Controller
{
    public function robots(): void
    {
        Response::sendSecurityHeaders();
        header('Content-Type: text/plain; charset=utf-8');

        $sitemapUrl = SeoService::absoluteUrl('/sitemap.xml');
        $llmsUrl = SeoService::absoluteUrl('/llms.txt');

        $aiEnabled = true;
        try {
            $site = SiteService::sharedData();
            $aiEnabled = ($site['settings']['seo_ai_crawlers_enabled'] ?? '1') !== '0';
        } catch (\Throwable $e) {
            $aiEnabled = true;
        }

        $disallowed = [
            '/admin',
            '/admin/',
            '/cabinet',
            '/cabinet/',
            '/customer-cabinet',
            '/api/',
            '/storage/',
        ];

        $searchBots = ['*', 'Googlebot', 'Bingbot'];
        $aiBots = [
            'OAI-SearchBot',
            'ChatGPT-User',
            'PerplexityBot',
            'ClaudeBot',
            'Claude-SearchBot',
            'Google-Extended',
            'Applebot-Extended',
            'cohere-ai',
        ];

        $lines = [];
        foreach ($searchBots as $bot) {
            $lines[] = 'User-agent: ' . $bot;
            $lines[] = 'Allow: /';
            foreach ($disallowed as $path) {
                $lines[] = 'Disallow: ' . $path;
            }
            $lines[] = '';
        }

        foreach ($aiBots as $bot) {
            $lines[] = 'User-agent: ' . $bot;
            if ($aiEnabled) {
                $lines[] = 'Allow: /';
                foreach ($disallowed as $path) {
                    $lines[] = 'Disallow: ' . $path;
                }
            } else {
                $lines[] = 'Disallow: /';
            }
            $lines[] = '';
        }

        $lines[] = 'Sitemap: ' . $sitemapUrl;
        $lines[] = 'LLMs-Txt: ' . $llmsUrl;

        echo implode("\n", $lines) . "\n";
    }

    public function sitemap(): void
    {
        Response::sendSecurityHeaders();
        header('Content-Type: application/xml; charset=utf-8');

        $staticPages = [
            ['path' => '/', 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['path' => '/products', 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['path' => '/services', 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['path' => '/why-us', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['path' => '/customers', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['path' => '/about-us', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['path' => '/careers', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['path' => '/blogs', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['path' => '/contact-us', 'changefreq' => 'monthly', 'priority' => '0.7'],
        ];

        $posts = (new BlogPostModel())->published();
        $products = (new ProductModel())->active();
        $today = date('Y-m-d');

        $xml = [];
        $xml[] = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($staticPages as $page) {
            $loc = htmlspecialchars(SeoService::absoluteUrl($page['path']), ENT_XML1, 'UTF-8');
            $xml[] = '  <url>';
            $xml[] = "    <loc>{$loc}</loc>";
            $xml[] = "    <lastmod>{$today}</lastmod>";
            $xml[] = "    <changefreq>{$page['changefreq']}</changefreq>";
            $xml[] = "    <priority>{$page['priority']}</priority>";
            $xml[] = '  </url>';
        }

        foreach ($products as $prod) {
            $slug = (string) ($prod['slug'] ?? '');
            if ($slug === '') {
                continue;
            }
            $loc = htmlspecialchars(SeoService::absoluteUrl('/products/' . $slug), ENT_XML1, 'UTF-8');
            $xml[] = '  <url>';
            $xml[] = "    <loc>{$loc}</loc>";
            $xml[] = "    <lastmod>{$today}</lastmod>";
            $xml[] = '    <changefreq>weekly</changefreq>';
            $xml[] = '    <priority>0.9</priority>';
            $xml[] = '  </url>';
        }

        foreach ($posts as $post) {
            $slug = (string) ($post['slug'] ?? '');
            if ($slug === '') {
                continue;
            }
            $loc = htmlspecialchars(SeoService::absoluteUrl('/blogs/' . $slug), ENT_XML1, 'UTF-8');
            $rawDate = $post['updated_at'] ?? $post['published_at'] ?? null;
            $lastmod = $rawDate ? date('Y-m-d', strtotime((string) $rawDate)) : $today;
            $xml[] = '  <url>';
            $xml[] = "    <loc>{$loc}</loc>";
            $xml[] = "    <lastmod>{$lastmod}</lastmod>";
            $xml[] = '    <changefreq>monthly</changefreq>';
            $xml[] = '    <priority>0.7</priority>';
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';
        echo implode("\n", $xml) . "\n";
    }

    public function llmsTxt(): void
    {
        Response::sendSecurityHeaders();
        header('Content-Type: text/plain; charset=utf-8');

        $site = SiteService::sharedData();
        $settings = $site['settings'] ?? [];
        $siteName = (string) ($settings['site_name'] ?? 'NexaQuare');
        $tagline = (string) ($settings['site_tagline'] ?? 'Silent Partner. Smart Solutions.');
        $summary = trim((string) ($settings['seo_llms_summary'] ?? ''));
        if ($summary === '') {
            $summary = (string) ($settings['hero_subtitle'] ?? 'Reliable, scalable white-label IT solutions, custom software engineering, and EduQuare school ERP.');
        }

        $services = (new ServiceModel())->active();
        $posts = (new BlogPostModel())->published();

        $out = [];
        $out[] = "# {$siteName}";
        $out[] = '';
        $out[] = "> {$tagline} — {$summary}";
        $out[] = '';
        $out[] = '## Core Pages';
        $out[] = '- [Home](' . SeoService::absoluteUrl('/') . '): Overview of NexaQuare white-label IT engineering and digital solutions.';
        $out[] = '- [Digital Products](' . SeoService::absoluteUrl('/products') . '): NexaQuare SaaS & digital product suite.';
        $out[] = '- [EduQuare School ERP](' . SeoService::absoluteUrl('/products/eduquare') . '): All-in-One School Management System (also at https://eduquare.com/).';
        $out[] = '- [Services](' . SeoService::absoluteUrl('/services') . '): White-label web development, custom software, data analytics, and managed IT retainers.';
        $out[] = '- [Why Us](' . SeoService::absoluteUrl('/why-us') . '): Why agencies and businesses partner with NexaQuare as a silent technical partner.';
        $out[] = '- [Customers](' . SeoService::absoluteUrl('/customers') . '): Case highlights and brands powered by NexaQuare.';
        $out[] = '- [About Us & FAQs](' . SeoService::absoluteUrl('/about-us') . '): Company background, leadership team, core values, and frequently asked questions.';
        $out[] = '- [Careers](' . SeoService::absoluteUrl('/careers') . '): Open roles and talent opportunities at NexaQuare.';
        $out[] = '- [Contact Us](' . SeoService::absoluteUrl('/contact-us') . '): Request a quote, EduQuare demo, or partnership inquiry.';
        $out[] = '';

        if ($services !== []) {
            $out[] = '## Services';
            foreach ($services as $svc) {
                $title = trim((string) ($svc['title'] ?? ''));
                $desc = trim(strip_tags((string) ($svc['summary'] ?? '')));
                if ($title !== '') {
                    $out[] = "- **{$title}**: {$desc}";
                }
            }
            $out[] = '';
        }

        if ($posts !== []) {
            $out[] = '## Recent Insights & Articles';
            foreach (array_slice($posts, 0, 10) as $post) {
                $title = trim((string) ($post['title'] ?? ''));
                $slug = trim((string) ($post['slug'] ?? ''));
                $excerpt = trim(strip_tags((string) ($post['excerpt'] ?? '')));
                if ($title !== '' && $slug !== '') {
                    $postUrl = SeoService::absoluteUrl('/blogs/' . $slug);
                    $out[] = "- [{$title}]({$postUrl}): {$excerpt}";
                }
            }
            $out[] = '';
        }

        $out[] = '## Contact & Extended Context';
        $out[] = '- Email: ' . (string) ($settings['contact_email'] ?? 'hey@nexaquare.com');
        $out[] = '- Phone: ' . (string) ($settings['contact_phone'] ?? '+91 8840844737');
        $out[] = '- Address: ' . (string) ($settings['contact_address'] ?? 'Gorakhpur, Uttar Pradesh, India');
        $out[] = '- Full AI Context: ' . SeoService::absoluteUrl('/llms-full.txt');
        $out[] = '- XML Sitemap: ' . SeoService::absoluteUrl('/sitemap.xml');

        echo implode("\n", $out) . "\n";
    }

    public function llmsFullTxt(): void
    {
        Response::sendSecurityHeaders();
        header('Content-Type: text/plain; charset=utf-8');

        $site = SiteService::sharedData();
        $settings = $site['settings'] ?? [];
        $siteName = (string) ($settings['site_name'] ?? 'NexaQuare');
        $tagline = (string) ($settings['site_tagline'] ?? 'Silent Partner. Smart Solutions.');

        $product = (new ProductModel())->bySlug('eduquare');
        $services = (new ServiceModel())->active();
        $faqs = (new FaqModel())->active();
        $posts = (new BlogPostModel())->published();

        $out = [];
        $out[] = "# {$siteName} — Complete AI & Search Reference";
        $out[] = '';
        $out[] = "**Tagline:** {$tagline}";
        $out[] = '**Website:** ' . SeoService::absoluteUrl('/');
        $out[] = '**Overview:** ' . (string) ($settings['hero_subtitle'] ?? '');
        $out[] = '';

        if ($product) {
            $out[] = '## Flagship Product: ' . (string) ($product['name'] ?? 'EduQuare');
            $out[] = trim(strip_tags((string) ($product['description'] ?? $product['summary'] ?? 'All-in-One School Management System powered by NexaQuare.')));
            $out[] = 'Product URL: ' . SeoService::absoluteUrl('/products');
            $out[] = '';
        }

        if ($services !== []) {
            $out[] = '## White-Label & IT Services';
            foreach ($services as $svc) {
                $title = trim((string) ($svc['title'] ?? ''));
                $cat = trim((string) ($svc['category'] ?? ''));
                $summary = trim(strip_tags((string) ($svc['summary'] ?? '')));
                $out[] = "### {$title}" . ($cat !== '' ? " ({$cat})" : '');
                $out[] = $summary;
                $out[] = '';
            }
        }

        if ($faqs !== []) {
            $out[] = '## Frequently Asked Questions';
            foreach ($faqs as $faq) {
                $q = trim((string) ($faq['question'] ?? ''));
                $a = trim(strip_tags((string) ($faq['answer'] ?? '')));
                if ($q !== '' && $a !== '') {
                    $out[] = "**Q: {$q}**";
                    $out[] = "A: {$a}";
                    $out[] = '';
                }
            }
        }

        if ($posts !== []) {
            $out[] = '## Published Blog Posts';
            foreach ($posts as $post) {
                $title = trim((string) ($post['title'] ?? ''));
                $slug = trim((string) ($post['slug'] ?? ''));
                $excerpt = trim(strip_tags((string) ($post['excerpt'] ?? '')));
                if ($title !== '' && $slug !== '') {
                    $out[] = "### {$title}";
                    $out[] = 'URL: ' . SeoService::absoluteUrl('/blogs/' . $slug);
                    $out[] = $excerpt;
                    $out[] = '';
                }
            }
        }

        echo implode("\n", $out) . "\n";
    }

    public function adsTxt(): void
    {
        Response::sendSecurityHeaders();
        header('Content-Type: text/plain; charset=utf-8');

        $content = '';
        try {
            $site = SiteService::sharedData();
            $content = trim((string) ($site['settings']['seo_ads_txt'] ?? ''));
        } catch (\Throwable $e) {
            $content = '';
        }

        if ($content === '') {
            $content = "# NexaQuare ads.txt\n# Add your authorized digital seller lines in Admin -> SEO & AI SEO (e.g. google.com, pub-XXXXXXXXXXXXXXXX, DIRECT, f08c47fec0942fa0)";
        }

        echo $content . "\n";
    }
}
