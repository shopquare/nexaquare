<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\BlogPostModel;
use App\Models\CustomerModel;
use App\Models\FaqModel;
use App\Models\PageModel;
use App\Models\PricingPlanModel;
use App\Models\ProductModel;
use App\Models\ServiceModel;
use App\Models\TeamMemberModel;
use App\Models\TestimonialModel;
use App\Models\TimelineModel;
use App\Services\SeoService;
use App\Services\SiteService;
use Core\Auth;
use Core\Controller;

final class PageController extends Controller
{
    public function home(): void
    {
        $page = (new PageModel())->bySlug('home');
        $featuredServices = (new ServiceModel())->featured();
        $timeline = (new TimelineModel())->active();
        $leadership = (new TeamMemberModel())->leadership();

        $this->view('pages/home', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
            'canonicalPath' => '/',
            'featuredServices' => $featuredServices,
            'timeline' => $timeline,
            'leadership' => $leadership,
            'loadLottie' => true,
        ]);
    }

    public function products(): void
    {
        $page = (new PageModel())->bySlug('products');
        $products = (new ProductModel())->active();

        $schemas = [
            SeoService::breadcrumbSchema([
                ['name' => 'Home', 'path' => '/'],
                ['name' => 'Our Digital Products', 'path' => '/products'],
            ]),
        ];

        $this->view('pages/products', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'Our Digital Products - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
            'canonicalPath' => '/products',
            'schemas' => $schemas,
            'products' => $products,
        ]);
    }

    public function productDetail(string $slug): void
    {
        $product = (new ProductModel())->bySlug($slug);
        if (!$product) {
            \Core\Response::abort(404, 'Product not found.');
            return;
        }
        $plans = ($slug === 'eduquare') ? (new PricingPlanModel())->byType('product') : [];
        $externalUrl = match ($slug) {
            'eduquare' => 'https://eduquare.com/',
            'securegate' => 'https://society.nexaquare.com/download',
            default => '',
        };
        $externalLabel = match ($slug) {
            'eduquare' => 'Visit eduquare.com ↗',
            'securegate' => 'Download App ↗',
            default => '',
        };

        $schemas = [
            SeoService::breadcrumbSchema([
                ['name' => 'Home', 'path' => '/'],
                ['name' => 'Products', 'path' => '/products'],
                ['name' => (string) $product['name'], 'path' => '/products/' . $slug],
            ]),
            SeoService::productSchema($product, $plans, $externalUrl),
        ];

        $this->view('pages/product-detail', [
            'pageTitle' => ($product['name'] ?? 'Product') . ' - NexaQuare',
            'metaDescription' => (string) ($product['tagline'] ?? $product['description'] ?? ''),
            'canonicalPath' => '/products/' . $slug,
            'ogImage' => !empty($product['image']) ? (string) $product['image'] : null,
            'schemas' => $schemas,
            'product' => $product,
            'plans' => $plans,
            'externalUrl' => $externalUrl,
            'externalLabel' => $externalLabel,
        ]);
    }

    public function services(): void
    {
        $page = (new PageModel())->bySlug('services');
        $q = trim((string) $this->request->query('q', ''));
        $services = (new ServiceModel())->active();
        if ($q !== '') {
            $services = array_values(array_filter($services, static function (array $s) use ($q): bool {
                return stripos($s['title'] . ' ' . $s['summary'] . ' ' . $s['category'], $q) !== false;
            }));
        }
        $plans = (new PricingPlanModel())->byType('service');
        $testimonials = (new TestimonialModel())->active();

        $schemas = [
            SeoService::breadcrumbSchema([
                ['name' => 'Home', 'path' => '/'],
                ['name' => 'Services', 'path' => '/services'],
            ]),
        ];
        $servicesSchema = SeoService::servicesSchema($services);
        if ($servicesSchema !== null) {
            $schemas[] = $servicesSchema;
        }

        $this->view('pages/services', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'Services - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
            'canonicalPath' => '/services',
            'schemas' => $schemas,
            'services' => $services,
            'searchQuery' => $q,
            'plans' => $plans,
            'testimonials' => $testimonials,
        ]);
    }

    public function whyUs(): void
    {
        $page = (new PageModel())->bySlug('why-us');
        $this->view('pages/why-us', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'Why Us - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
            'canonicalPath' => '/why-us',
            'schemas' => [
                SeoService::breadcrumbSchema([
                    ['name' => 'Home', 'path' => '/'],
                    ['name' => 'Why Us', 'path' => '/why-us'],
                ]),
            ],
        ]);
    }

    public function customers(): void
    {
        $page = (new PageModel())->bySlug('customers');
        $customers = (new CustomerModel())->active();
        $this->view('pages/customers', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'Our Customers - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
            'canonicalPath' => '/customers',
            'schemas' => [
                SeoService::breadcrumbSchema([
                    ['name' => 'Home', 'path' => '/'],
                    ['name' => 'Our Customers', 'path' => '/customers'],
                ]),
            ],
            'customers' => $customers,
        ]);
    }

    public function aboutUs(): void
    {
        $page = (new PageModel())->bySlug('about-us');
        $team = (new TeamMemberModel())->active();
        $faqs = (new FaqModel())->active();

        $schemas = [
            SeoService::breadcrumbSchema([
                ['name' => 'Home', 'path' => '/'],
                ['name' => 'About Us', 'path' => '/about-us'],
            ]),
        ];
        $faqSchema = SeoService::faqSchema($faqs);
        if ($faqSchema !== null) {
            $schemas[] = $faqSchema;
        }

        $this->view('pages/about-us', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'About Us - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
            'canonicalPath' => '/about-us',
            'schemas' => $schemas,
            'team' => $team,
            'faqs' => $faqs,
        ]);
    }

    public function careers(): void
    {
        $page = (new PageModel())->bySlug('careers');
        $this->view('pages/careers', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'Careers - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
            'canonicalPath' => '/careers',
            'schemas' => [
                SeoService::breadcrumbSchema([
                    ['name' => 'Home', 'path' => '/'],
                    ['name' => 'Careers', 'path' => '/careers'],
                ]),
            ],
        ]);
    }

    public function blogs(): void
    {
        $page = (new PageModel())->bySlug('blogs');
        $blogModel = new BlogPostModel();
        $category = (string) $this->request->query('category', 'all');
        $posts = $blogModel->published($category);
        $categories = $blogModel->categories();

        $this->view('pages/blogs', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'Blogs - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
            'canonicalPath' => '/blogs',
            'schemas' => [
                SeoService::breadcrumbSchema([
                    ['name' => 'Home', 'path' => '/'],
                    ['name' => 'Blogs', 'path' => '/blogs'],
                ]),
            ],
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $category,
        ]);
    }

    public function blogDetail(string $slug): void
    {
        $blogModel = new BlogPostModel();
        $post = $blogModel->bySlug($slug);
        if (!$post) {
            \Core\Response::abort(404, 'Blog post not found.');
            return;
        }
        $allPosts = $blogModel->published();
        $relatedPosts = array_values(array_filter($allPosts, static function (array $item) use ($post): bool {
            return (int) $item['id'] !== (int) $post['id'];
        }));
        $relatedPosts = array_slice($relatedPosts, 0, 2);

        $site = SiteService::sharedData();
        $settings = $site['settings'] ?? [];

        $this->view('pages/blog-detail', [
            'pageTitle' => $post['title'] . ' - NexaQuare',
            'metaDescription' => $post['excerpt'],
            'canonicalPath' => '/blogs/' . $post['slug'],
            'ogType' => 'article',
            'ogImage' => !empty($post['featured_image']) ? (string) $post['featured_image'] : null,
            'publishedAt' => !empty($post['published_at']) ? date('c', strtotime((string) $post['published_at'])) : null,
            'modifiedAt' => !empty($post['updated_at']) ? date('c', strtotime((string) $post['updated_at'])) : null,
            'section' => $post['category'] ?? null,
            'schemas' => [
                SeoService::breadcrumbSchema([
                    ['name' => 'Home', 'path' => '/'],
                    ['name' => 'Blogs', 'path' => '/blogs'],
                    ['name' => (string) $post['title'], 'path' => '/blogs/' . $post['slug']],
                ]),
                SeoService::blogPostingSchema($post, $settings),
            ],
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function contactUs(): void
    {
        $page = (new PageModel())->bySlug('contact-us');
        $this->view('pages/contact-us', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'Contact Us - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
            'canonicalPath' => '/contact-us',
            'schemas' => [
                SeoService::breadcrumbSchema([
                    ['name' => 'Home', 'path' => '/'],
                    ['name' => 'Contact Us', 'path' => '/contact-us'],
                ]),
            ],
        ]);
    }

    public function customerCabinet(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::isAdmin() ? '/admin' : '/cabinet/dashboard');
            return;
        }
        $page = (new PageModel())->bySlug('customer-cabinet');
        $this->view('pages/customer-cabinet', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'Customer Cabinet - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
            'canonicalPath' => '/customer-cabinet',
            'robots' => 'noindex, nofollow',
        ]);
    }
}
