<?php

declare(strict_types=1);

namespace Modules\Admin\Controllers;

use App\Models\BlogPostModel;
use App\Models\ContactMessageModel;
use App\Models\ModuleModel;
use App\Models\NewsletterModel;
use App\Models\PageModel;
use App\Models\ProductModel;
use App\Models\QuoteModel;
use App\Models\ServiceModel;
use App\Models\SettingModel;
use App\Models\UserModel;
use App\Services\SeoService;
use App\Services\SiteService;
use App\Validators\Validator;
use Core\Auth;
use Core\Controller;
use Core\Database;
use Core\Session;

final class AdminController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::isAdmin()) {
            $this->redirect('/admin');
            return;
        }
        $this->view('admin/login', [
            'pageTitle' => 'Admin Login - NexaQuare',
            'error' => Session::flash('error'),
        ], 'admin');
    }

    public function loginSubmit(): void
    {
        $email = (string) $this->request->input('email', '');
        $password = (string) $this->request->input('password', '');
        if (!Auth::attempt($email, $password) || !Auth::isAdmin()) {
            Session::flash('error', 'Invalid administrator credentials.');
            $this->redirect('/admin/login');
            return;
        }
        $this->redirect('/admin');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/admin/login');
    }

    public function dashboard(): void
    {
        $quotesModel = new QuoteModel();
        $contactsModel = new ContactMessageModel();
        $subsModel = new NewsletterModel();
        $servicesModel = new ServiceModel();
        $productsModel = new ProductModel();
        $blogsModel = new BlogPostModel();
        $usersModel = new UserModel();

        $this->view('admin/dashboard', [
            'pageTitle' => 'Admin Dashboard - NexaQuare',
            'stats' => [
                'quotes' => $quotesModel->count(),
                'new_quotes' => $quotesModel->count("status = 'new'"),
                'contacts' => $contactsModel->count(),
                'unread_contacts' => $contactsModel->count("status = 'unread'"),
                'subscribers' => $subsModel->count("status = 'subscribed'"),
                'products' => $productsModel->count('is_active = 1'),
                'services' => $servicesModel->count('is_active = 1'),
                'blogs' => $blogsModel->count("status = 'published'"),
                'users' => $usersModel->count(),
            ],
            'recentQuotes' => $quotesModel->findAll('1=1', [], 'created_at DESC LIMIT 5'),
            'recentContacts' => $contactsModel->findAll('1=1', [], 'created_at DESC LIMIT 5'),
        ], 'admin');
    }

    public function products(): void
    {
        $model = new ProductModel();
        $items = $model->findAll('1=1', [], 'id ASC');
        $editId = (int) $this->request->query('edit', 0);
        $editing = $editId > 0 ? $model->find($editId) : null;

        $this->view('admin/products', [
            'pageTitle' => 'Manage Products - NexaQuare',
            'products' => $items,
            'editing' => $editing,
            'flash' => Session::flash('success'),
            'error' => Session::flash('error'),
        ], 'admin');
    }

    public function storeProduct(): void
    {
        $data = $this->request->all();
        $errors = Validator::validate($data, [
            'name' => 'required|min:2|max:120',
            'tagline' => 'required|min:3|max:200',
            'description' => 'required|min:5|max:2000',
        ]);
        if ($errors !== []) {
            Session::flash('error', 'Name, tagline, and description are required.');
            $this->redirect('/admin/products');
            return;
        }

        $model = new ProductModel();
        $editId = (int) ($data['id'] ?? 0);
        $existing = $editId > 0 ? $model->find($editId) : null;

        $rawSlug = trim((string) ($data['slug'] ?? ''));
        $slugSource = $rawSlug !== '' ? $rawSlug : (string) $data['name'];
        $slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $slugSource), '-'));
        if ($slug === '') {
            $slug = 'product-' . time();
        }

        $imagePath = trim((string) ($data['image'] ?? ($existing['image'] ?? '')));
        if (isset($_FILES['image_file']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $tmp = (string) $_FILES['image_file']['tmp_name'];
            $size = (int) ($_FILES['image_file']['size'] ?? 0);
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = $finfo ? (string) finfo_file($finfo, $tmp) : '';
            if ($finfo) {
                finfo_close($finfo);
            }
            $extMap = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif',
            ];
            if ($size > 0 && $size <= 5242880 && isset($extMap[$mime])) {
                $uploadDir = BASE_PATH . '/public/uploads';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $filename = 'product-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . $extMap[$mime];
                if (move_uploaded_file($tmp, $uploadDir . '/' . $filename)) {
                    $imagePath = 'public/uploads/' . $filename;
                }
            }
        }

        $featuresRaw = trim((string) ($data['features_json'] ?? ''));
        if ($featuresRaw !== '') {
            $decoded = json_decode($featuresRaw, true);
            if (!is_array($decoded)) {
                Session::flash('error', 'Features JSON must be valid JSON.');
                $this->redirect('/admin/products' . ($existing ? '?edit=' . $editId : ''));
                return;
            }
            $featuresJson = json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } else {
            $featuresJson = $existing ? (string) ($existing['features_json'] ?? '{}') : '{}';
        }

        $payload = [
            'name' => trim((string) $data['name']),
            'slug' => $slug,
            'tagline' => trim((string) $data['tagline']),
            'description' => trim((string) $data['description']),
            'image' => $imagePath !== '' ? $imagePath : 'assets/images/eduquare-1024x559.webp',
            'features_json' => $featuresJson,
            'is_active' => isset($data['is_active']) ? 1 : 0,
        ];

        if ($existing) {
            $model->update($editId, $payload);
            Session::flash('success', 'Product updated successfully.');
        } else {
            $model->create($payload);
            Session::flash('success', 'Product created successfully.');
        }
        SiteService::clearCache();
        $this->redirect('/admin/products');
    }

    public function toggleProduct(string $id): void
    {
        $model = new ProductModel();
        $prod = $model->find((int) $id);
        if ($prod) {
            $model->update((int) $id, ['is_active' => $prod['is_active'] ? 0 : 1]);
            SiteService::clearCache();
            Session::flash('success', 'Product status updated.');
        }
        $this->redirect('/admin/products');
    }

    public function deleteProduct(string $id): void
    {
        (new ProductModel())->delete((int) $id);
        SiteService::clearCache();
        Session::flash('success', 'Product deleted.');
        $this->redirect('/admin/products');
    }

    public function services(): void
    {
        $items = (new ServiceModel())->findAll('1=1', [], 'sort_order ASC, id DESC');
        $this->view('admin/services', [
            'pageTitle' => 'Manage Services - NexaQuare',
            'services' => $items,
            'flash' => Session::flash('success'),
            'error' => Session::flash('error'),
        ], 'admin');
    }

    public function storeService(): void
    {
        $data = $this->request->all();
        $errors = Validator::validate($data, [
            'title' => 'required|min:2|max:140',
            'summary' => 'required|min:5|max:1000',
        ]);
        if ($errors !== []) {
            Session::flash('error', 'Title and summary are required.');
            $this->redirect('/admin/services');
            return;
        }
        $slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', (string) $data['title']), '-')) . '-' . time();
        (new ServiceModel())->create([
            'title' => trim((string) $data['title']),
            'slug' => $slug,
            'summary' => trim((string) $data['summary']),
            'icon' => trim((string) ($data['icon'] ?? 'assets/images/icon-1.webp')),
            'category' => trim((string) ($data['category'] ?? 'Core')),
            'is_featured' => isset($data['is_featured']) ? 1 : 0,
            'sort_order' => (int) ($data['sort_order'] ?? 10),
            'is_active' => 1,
        ]);
        Session::flash('success', 'Service created successfully.');
        $this->redirect('/admin/services');
    }

    public function deleteService(string $id): void
    {
        (new ServiceModel())->delete((int) $id);
        Session::flash('success', 'Service deleted.');
        $this->redirect('/admin/services');
    }

    public function blogs(): void
    {
        $posts = (new BlogPostModel())->findAll('1=1', [], 'created_at DESC');
        $this->view('admin/blogs', [
            'pageTitle' => 'Manage Blogs - NexaQuare',
            'posts' => $posts,
            'flash' => Session::flash('success'),
            'error' => Session::flash('error'),
        ], 'admin');
    }

    public function storeBlog(): void
    {
        $data = $this->request->all();
        $errors = Validator::validate($data, [
            'title' => 'required|min:3|max:200',
            'category' => 'required|max:80',
            'excerpt' => 'required|min:5|max:500',
        ]);
        if ($errors !== []) {
            Session::flash('error', 'Title, category, and excerpt are required.');
            $this->redirect('/admin/blogs');
            return;
        }
        $featuredImage = trim((string) ($data['featured_image'] ?? ''));
        if (isset($_FILES['featured_image_file']) && ($_FILES['featured_image_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $tmp = (string) $_FILES['featured_image_file']['tmp_name'];
            $size = (int) ($_FILES['featured_image_file']['size'] ?? 0);
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = $finfo ? (string) finfo_file($finfo, $tmp) : '';
            if ($finfo) {
                finfo_close($finfo);
            }
            $extMap = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif',
            ];
            if ($size > 0 && $size <= 5242880 && isset($extMap[$mime])) {
                $uploadDir = BASE_PATH . '/public/uploads';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $filename = 'blog-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . $extMap[$mime];
                if (move_uploaded_file($tmp, $uploadDir . '/' . $filename)) {
                    $featuredImage = 'public/uploads/' . $filename;
                }
            }
        }

        $slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', (string) $data['title']), '-')) . '-' . time();
        $content = trim((string) ($data['content'] ?? ''));
        (new BlogPostModel())->create([
            'author_id' => Auth::user()['id'] ?? null,
            'title' => trim((string) $data['title']),
            'slug' => $slug,
            'category' => trim((string) $data['category']),
            'excerpt' => trim((string) $data['excerpt']),
            'content' => $content !== '' ? $content : trim((string) $data['excerpt']),
            'featured_image' => $featuredImage !== '' ? $featuredImage : null,
            'status' => 'published',
        ]);
        Session::flash('success', 'Blog post published.');
        $this->redirect('/admin/blogs');
    }

    public function deleteBlog(string $id): void
    {
        (new BlogPostModel())->delete((int) $id);
        Session::flash('success', 'Blog post deleted.');
        $this->redirect('/admin/blogs');
    }

    public function leads(): void
    {
        $page = max(1, (int) $this->request->query('page', 1));
        $quotes = (new QuoteModel())->paginate($page, 15, '1=1', [], 'created_at DESC');
        $contacts = (new ContactMessageModel())->paginate($page, 15, '1=1', [], 'created_at DESC');
        $subscribers = (new NewsletterModel())->findAll('1=1', [], 'created_at DESC LIMIT 50');

        $this->view('admin/leads', [
            'pageTitle' => 'Leads & Inquiries - NexaQuare',
            'quotes' => $quotes,
            'contacts' => $contacts,
            'subscribers' => $subscribers,
            'flash' => Session::flash('success'),
        ], 'admin');
    }

    public function updateQuoteStatus(string $id): void
    {
        $status = (string) $this->request->input('status', 'reviewing');
        if (in_array($status, ['new', 'reviewing', 'quoted', 'closed'], true)) {
            (new QuoteModel())->update((int) $id, ['status' => $status]);
            Session::flash('success', 'Quote status updated.');
        }
        $this->redirect('/admin/leads');
    }

    public function exportSubscribers(): void
    {
        $rows = (new NewsletterModel())->findAll('1=1', [], 'created_at DESC');
        $filename = 'nexaquare-subscribers-' . date('Y-m-d') . '.csv';

        \Core\Response::sendSecurityHeaders();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        if ($out === false) {
            return;
        }
        fputcsv($out, ['ID', 'Email', 'Status', 'IP Address', 'Subscribed At']);
        foreach ($rows as $row) {
            $safeCell = static function (string $val): string {
                return preg_match('/^[=+\-@\t\r]/', $val) ? "'" . $val : $val;
            };
            fputcsv($out, [
                (string) ($row['id'] ?? ''),
                $safeCell((string) ($row['email'] ?? '')),
                $safeCell((string) ($row['status'] ?? '')),
                $safeCell((string) ($row['ip_address'] ?? '')),
                $safeCell((string) ($row['created_at'] ?? '')),
            ]);
        }
        fclose($out);
    }

    public function toggleSubscriber(string $id): void
    {
        $model = new NewsletterModel();
        $sub = $model->find((int) $id);
        if ($sub) {
            $nextStatus = ($sub['status'] ?? '') === 'subscribed' ? 'unsubscribed' : 'subscribed';
            $model->update((int) $id, ['status' => $nextStatus]);
            Session::flash('success', 'Subscriber status updated to ' . $nextStatus . '.');
        }
        $this->redirect('/admin/leads');
    }

    public function deleteSubscriber(string $id): void
    {
        (new NewsletterModel())->delete((int) $id);
        Session::flash('success', 'Subscriber removed.');
        $this->redirect('/admin/leads');
    }

    public function settings(): void
    {
        $rows = (new SettingModel())->findAll('1=1', [], 'setting_group ASC, id ASC');
        $modules = (new ModuleModel())->findAll('1=1', [], 'id ASC');
        $this->view('admin/settings', [
            'pageTitle' => 'System Settings - NexaQuare',
            'settingRows' => $rows,
            'modules' => $modules,
            'flash' => Session::flash('success'),
        ], 'admin');
    }

    public function saveSettings(): void
    {
        $model = new SettingModel();
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $input = $this->request->input('settings', []);
            if (is_array($input)) {
                foreach ($input as $k => $v) {
                    $model->upsert((string) $k, trim((string) $v));
                }
            }
            $pdo->commit();
            SiteService::clearCache();
            Session::flash('success', 'Settings saved successfully.');
        } catch (\Throwable $e) {
            $pdo->rollBack();
            Session::flash('error', 'Could not save settings.');
        }
        $this->redirect('/admin/settings');
    }

    public function toggleModule(string $id): void
    {
        $m = (new ModuleModel())->find((int) $id);
        if ($m) {
            (new ModuleModel())->update((int) $id, ['is_active' => $m['is_active'] ? 0 : 1]);
            SiteService::clearCache();
            Session::flash('success', 'Module status updated.');
        }
        $this->redirect('/admin/settings');
    }

    public function users(): void
    {
        $users = (new UserModel())->allWithRoles();
        $roles = Database::connection()->query('SELECT * FROM roles ORDER BY id ASC')->fetchAll();
        $this->view('admin/users', [
            'pageTitle' => 'Users & Roles - NexaQuare',
            'users' => $users,
            'roles' => $roles,
            'flash' => Session::flash('success'),
        ], 'admin');
    }

    public function seo(): void
    {
        $pages = (new PageModel())->findAll('1=1', [], 'id ASC');
        $blogsCount = (new BlogPostModel())->count("status = 'published'");
        $site = SiteService::sharedData();

        $this->view('admin/seo', [
            'pageTitle' => 'SEO & AI SEO - NexaQuare',
            'pages' => $pages,
            'blogsCount' => $blogsCount,
            'seoSettings' => $site['settings'] ?? [],
            'baseOrigin' => SeoService::baseOrigin(),
            'flash' => Session::flash('success'),
            'error' => Session::flash('error'),
        ], 'admin');
    }

    public function saveSeoGlobal(): void
    {
        $input = $this->request->input('seo', []);
        if (!is_array($input)) {
            $this->redirect('/admin/seo');
            return;
        }

        $allowed = [
            'seo_site_url' => 'text',
            'seo_default_og_image' => 'text',
            'seo_default_robots' => 'text',
            'seo_ai_crawlers_enabled' => 'text',
            'seo_llms_summary' => 'textarea',
            'seo_organization_knows_about' => 'textarea',
            'seo_google_verification' => 'text',
            'seo_bing_verification' => 'text',
            'seo_ads_txt' => 'textarea',
        ];

        $model = new SettingModel();
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            foreach ($allowed as $key => $type) {
                if (array_key_exists($key, $input)) {
                    $val = trim((string) $input[$key]);
                    if ($key === 'seo_site_url') {
                        $val = rtrim($val, '/');
                    }
                    $model->upsert($key, $val, 'seo', $type);
                }
            }
            $pdo->commit();
            SiteService::clearCache();
            Session::flash('success', 'Global SEO & AI SEO settings saved.');
        } catch (\Throwable $e) {
            $pdo->rollBack();
            Session::flash('error', 'Could not save SEO settings.');
        }

        $this->redirect('/admin/seo');
    }

    public function saveSeoPages(): void
    {
        $pagesInput = $this->request->input('pages', []);
        if (!is_array($pagesInput)) {
            $this->redirect('/admin/seo');
            return;
        }

        $pageModel = new PageModel();
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            foreach ($pagesInput as $id => $fields) {
                if (!is_array($fields)) {
                    continue;
                }
                $title = trim((string) ($fields['title'] ?? ''));
                $metaDesc = trim((string) ($fields['meta_description'] ?? ''));
                if ($title !== '') {
                    $pageModel->update((int) $id, [
                        'title' => mb_substr($title, 0, 200),
                        'meta_description' => mb_substr($metaDesc, 0, 320),
                    ]);
                }
            }
            $pdo->commit();
            SiteService::clearCache();
            Session::flash('success', 'Page SEO titles and meta descriptions updated.');
        } catch (\Throwable $e) {
            $pdo->rollBack();
            Session::flash('error', 'Could not update page SEO metadata.');
        }

        $this->redirect('/admin/seo');
    }
}
