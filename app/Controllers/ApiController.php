<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\BlogPostModel;
use App\Models\ContactMessageModel;
use App\Models\FaqModel;
use App\Models\NewsletterModel;
use App\Models\ProductModel;
use App\Models\QuoteModel;
use App\Models\ServiceModel;
use App\Validators\Validator;
use Core\Auth;
use Core\Controller;
use Core\Logger;

final class ApiController extends Controller
{
    public function submitQuote(): void
    {
        $input = $this->request->all();
        $errors = Validator::validate($input, [
            'name' => 'required|min:2|max:120',
            'email' => 'required|email|max:160',
            'service' => 'required|max:160',
            'details' => 'max:2000',
        ]);

        if ($errors !== []) {
            $this->json(false, 'Please check the highlighted fields.', [], $errors, 422);
            return;
        }

        $id = (new QuoteModel())->create([
            'name' => trim((string) $input['name']),
            'email' => strtolower(trim((string) $input['email'])),
            'service' => trim((string) $input['service']),
            'details' => trim((string) ($input['details'] ?? '')),
            'status' => 'new',
            'ip_address' => $this->request->ip(),
        ]);

        Logger::info('New quote submitted', ['quote_id' => $id]);
        $this->json(true, 'Thank you! Your quote request has been received. We will contact you shortly.', ['id' => $id], [], 201);
    }

    public function submitContact(): void
    {
        $input = $this->request->all();
        $errors = Validator::validate($input, [
            'name' => 'required|min:2|max:120',
            'email' => 'required|email|max:160',
            'subject' => 'max:200',
            'message' => 'required|min:5|max:4000',
        ]);

        if ($errors !== []) {
            $this->json(false, 'Please fill in all required fields with a valid email.', [], $errors, 422);
            return;
        }

        $id = (new ContactMessageModel())->create([
            'name' => trim((string) $input['name']),
            'email' => strtolower(trim((string) $input['email'])),
            'subject' => trim((string) ($input['subject'] ?? 'General Inquiry')),
            'message' => trim((string) $input['message']),
            'status' => 'unread',
            'ip_address' => $this->request->ip(),
        ]);

        Logger::info('New contact message', ['contact_id' => $id]);
        $this->json(true, 'Message sent! Our team at NexaQuare will reply within 24 hours.', ['id' => $id], [], 201);
    }

    public function subscribeNewsletter(): void
    {
        $input = $this->request->all();
        $errors = Validator::validate($input, [
            'email' => 'required|email|max:160',
        ]);

        if ($errors !== []) {
            $this->json(false, 'Ops! Something went wrong, please enter a valid email.', [], $errors, 422);
            return;
        }

        $email = strtolower(trim((string) $input['email']));
        $model = new NewsletterModel();
        $existing = $model->findBy('email', $email);
        if ($existing) {
            if ($existing['status'] !== 'subscribed') {
                $model->update($existing['id'], ['status' => 'subscribed']);
            }
            $this->json(true, 'You have been successfully Subscribed!', ['already_subscribed' => true]);
            return;
        }

        $id = $model->create([
            'email' => $email,
            'status' => 'subscribed',
            'ip_address' => $this->request->ip(),
        ]);

        $this->json(true, 'You have been successfully Subscribed!', ['id' => $id], [], 201);
    }

    public function login(): void
    {
        $input = $this->request->all();
        $errors = Validator::validate($input, [
            'email' => 'required|email',
            'password' => 'required|min:4',
        ]);

        if ($errors !== []) {
            $this->json(false, 'Please enter both your email address and password.', [], $errors, 422);
            return;
        }

        if (!Auth::attempt((string) $input['email'], (string) $input['password'])) {
            $this->json(false, 'Invalid email or password.', [], ['auth' => ['Invalid credentials']], 401);
            return;
        }

        $user = Auth::user();
        $redirect = Auth::isAdmin() ? url('/admin') : url('/cabinet/dashboard');
        $this->json(true, 'Signed in successfully.', [
            'user' => [
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role_slug'],
            ],
            'redirect' => $redirect,
        ]);
    }

    public function servicesList(): void
    {
        $services = (new ServiceModel())->active();
        $this->json(true, 'Services loaded', ['services' => $services]);
    }

    public function blogsList(): void
    {
        $cat = (string) $this->request->query('category', 'all');
        $posts = (new BlogPostModel())->published($cat);
        $this->json(true, 'Blog posts loaded', ['posts' => $posts]);
    }

    public function search(): void
    {
        $q = trim((string) $this->request->query('q', ''));
        $needle = mb_strtolower($q);
        $results = [];

        $services = (new ServiceModel())->active();
        $products = (new ProductModel())->active();
        $posts = (new BlogPostModel())->published();
        $faqs = (new FaqModel())->active();

        if ($needle === '') {
            foreach ($products as $prod) {
                $results[] = [
                    'type' => 'Product',
                    'title' => (string) ($prod['name'] ?? 'Product'),
                    'subtitle' => trim(strip_tags((string) ($prod['tagline'] ?? $prod['description'] ?? ''))),
                    'url' => url('/products/' . ($prod['slug'] ?? '')),
                ];
            }
            foreach (array_slice($services, 0, 4) as $svc) {
                $results[] = [
                    'type' => 'Service',
                    'title' => (string) $svc['title'],
                    'subtitle' => trim(strip_tags((string) ($svc['summary'] ?? ''))),
                    'url' => url('/services') . '?q=' . urlencode((string) $svc['title']),
                ];
            }
            if ($posts !== []) {
                $firstPost = $posts[0];
                $results[] = [
                    'type' => 'Blog',
                    'title' => (string) $firstPost['title'],
                    'subtitle' => trim(strip_tags((string) ($firstPost['excerpt'] ?? ''))),
                    'url' => url('/blogs/' . $firstPost['slug']),
                ];
            }
            $this->json(true, 'Suggestions loaded', [
                'query' => '',
                'results' => $results,
            ]);
            return;
        }

        foreach ($products as $prod) {
            $prodHay = mb_strtolower(($prod['name'] ?? '') . ' ' . ($prod['tagline'] ?? '') . ' ' . ($prod['description'] ?? '') . ' school erp society gate security');
            if (str_contains($prodHay, $needle)) {
                $results[] = [
                    'type' => 'Product',
                    'title' => (string) ($prod['name'] ?? 'Product'),
                    'subtitle' => trim(strip_tags((string) ($prod['tagline'] ?? $prod['description'] ?? ''))),
                    'url' => url('/products/' . ($prod['slug'] ?? '')),
                ];
            }
        }

        foreach ($services as $svc) {
            $hay = mb_strtolower(($svc['title'] ?? '') . ' ' . ($svc['summary'] ?? '') . ' ' . ($svc['category'] ?? ''));
            if (str_contains($hay, $needle)) {
                $results[] = [
                    'type' => 'Service',
                    'title' => (string) $svc['title'],
                    'subtitle' => trim(strip_tags((string) ($svc['summary'] ?? ''))),
                    'url' => url('/services') . '?q=' . urlencode((string) $svc['title']),
                ];
            }
        }

        foreach ($posts as $post) {
            $hay = mb_strtolower(($post['title'] ?? '') . ' ' . ($post['excerpt'] ?? '') . ' ' . ($post['category'] ?? ''));
            if (str_contains($hay, $needle)) {
                $results[] = [
                    'type' => 'Blog',
                    'title' => (string) $post['title'],
                    'subtitle' => trim(strip_tags((string) ($post['excerpt'] ?? ''))),
                    'url' => url('/blogs/' . $post['slug']),
                ];
            }
        }

        foreach ($faqs as $faq) {
            $hay = mb_strtolower(($faq['question'] ?? '') . ' ' . ($faq['answer'] ?? ''));
            if (str_contains($hay, $needle)) {
                $results[] = [
                    'type' => 'FAQ',
                    'title' => (string) $faq['question'],
                    'subtitle' => trim(strip_tags((string) ($faq['answer'] ?? ''))),
                    'url' => url('/about-us') . '#faq',
                ];
            }
        }

        $pages = [
            ['title' => 'Why Partner With NexaQuare', 'subtitle' => 'Quality at scale, turnaround time, and cost-effective white-label delivery.', 'url' => url('/why-us'), 'keywords' => 'why us partner white label quality'],
            ['title' => 'Our Customers & Case Highlights', 'subtitle' => 'Brands, agencies, and institutions powered by NexaQuare.', 'url' => url('/customers'), 'keywords' => 'customers clients portfolio case studies'],
            ['title' => 'About NexaQuare & Leadership', 'subtitle' => 'Our team, core values, and company story.', 'url' => url('/about-us'), 'keywords' => 'about us team founder leadership'],
            ['title' => 'Careers at NexaQuare', 'subtitle' => 'Explore open opportunities and join our engineering team.', 'url' => url('/careers'), 'keywords' => 'careers jobs hiring engineering'],
            ['title' => 'Contact Us & Request a Quote', 'subtitle' => 'Talk to our team for white-label IT or an EduQuare demo.', 'url' => url('/contact-us'), 'keywords' => 'contact quote demo support email phone'],
        ];
        foreach ($pages as $pg) {
            if (str_contains(mb_strtolower($pg['title'] . ' ' . $pg['subtitle'] . ' ' . $pg['keywords']), $needle)) {
                $results[] = [
                    'type' => 'Page',
                    'title' => $pg['title'],
                    'subtitle' => $pg['subtitle'],
                    'url' => $pg['url'],
                ];
            }
        }

        $this->json(true, 'Search results loaded', [
            'query' => $q,
            'results' => array_slice($results, 0, 8),
        ]);
    }
}
