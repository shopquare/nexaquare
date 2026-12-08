<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\BlogPostModel;
use App\Models\ContactMessageModel;
use App\Models\NewsletterModel;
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
}
