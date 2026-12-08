<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\QuoteModel;
use Core\Auth;
use Core\Controller;

final class CabinetController extends Controller
{
    public function dashboard(): void
    {
        $user = Auth::user();
        $quotes = (new QuoteModel())->findAll('email = ?', [$user['email']], 'created_at DESC');

        $this->view('pages/cabinet-dashboard', [
            'pageTitle' => 'Client Dashboard - NexaQuare',
            'metaDescription' => 'Your NexaQuare Customer Cabinet',
            'robots' => 'noindex, nofollow',
            'canonicalPath' => '/cabinet/dashboard',
            'quotes' => $quotes,
        ]);
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/customer-cabinet');
    }
}
