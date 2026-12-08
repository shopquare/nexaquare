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
            'featuredServices' => $featuredServices,
            'timeline' => $timeline,
            'leadership' => $leadership,
            'loadLottie' => true,
        ]);
    }

    public function products(): void
    {
        $page = (new PageModel())->bySlug('products');
        $product = (new ProductModel())->bySlug('eduquare');
        $plans = (new PricingPlanModel())->byType('product');

        $this->view('pages/products', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'Our Digital Products - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
            'product' => $product,
            'plans' => $plans,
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

        $this->view('pages/services', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'Services - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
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
            'customers' => $customers,
        ]);
    }

    public function aboutUs(): void
    {
        $page = (new PageModel())->bySlug('about-us');
        $team = (new TeamMemberModel())->active();
        $faqs = (new FaqModel())->active();
        $this->view('pages/about-us', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'About Us - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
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
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $category,
        ]);
    }

    public function blogDetail(string $slug): void
    {
        $post = (new BlogPostModel())->bySlug($slug);
        if (!$post) {
            \Core\Response::abort(404, 'Blog post not found.');
            return;
        }
        $this->view('pages/blog-detail', [
            'pageTitle' => $post['title'] . ' - NexaQuare',
            'metaDescription' => $post['excerpt'],
            'post' => $post,
        ]);
    }

    public function contactUs(): void
    {
        $page = (new PageModel())->bySlug('contact-us');
        $this->view('pages/contact-us', [
            'page' => $page,
            'pageTitle' => $page['title'] ?? 'Contact Us - NexaQuare',
            'metaDescription' => $page['meta_description'] ?? '',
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
        ]);
    }
}
