<?php
declare(strict_types=1);
namespace App\Models;
use App\Services\SiteService;
use Core\Model;

final class ProductModel extends Model
{
    protected string $table = 'products';
    private static bool $checked = false;

    public function active(): array
    {
        $this->ensureSecureGateSeeded();
        return $this->findAll('is_active = 1', [], 'id ASC');
    }

    public function bySlug(string $slug): ?array
    {
        $this->ensureSecureGateSeeded();
        $stmt = $this->db()->prepare('SELECT * FROM products WHERE slug = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    private function ensureSecureGateSeeded(): void
    {
        if (self::$checked) {
            return;
        }
        self::$checked = true;

        $flagFile = STORAGE_PATH . '/cache/securegate_seeded.flag';
        if (is_file($flagFile)) {
            return;
        }

        try {
            $stmt = $this->db()->prepare("SELECT id FROM products WHERE slug = 'securegate' LIMIT 1");
            $stmt->execute();
            if (!$stmt->fetchColumn()) {
                $sgFeatures = json_encode([
                    'society_admins' => [
                        ['Automated Billing & Collections', 'Single and bulk flat invoice generation with CSV ledger export.'],
                        ['Multi-Gate & Staff Control', 'Provision guard accounts, manage multiple gates, and track shift handovers.'],
                        ['Resident Onboarding', 'Review pending registrations and maintain verified flat occupant directories.'],
                        ['Governance & Facilities', 'Manage clubhouse bookings, polls, notices, complaints, and audit logs.'],
                    ],
                    'guards' => [
                        ['Gatekeeper Terminal', 'Fast visitor logging with Swiggy, Zomato, Amazon, Blinkit, Cab, and Guest tags.'],
                        ['Real-Time Decision Popups', 'Instant audio chime feedback on resident approval or denial without page reloads.'],
                        ['Emergency SOS Response', 'Audio siren alerts with 1-tap resident calling and multi-stage incident workflow.'],
                        ['Vehicle & Handover Logs', 'Track vehicle entry/exit and structured guard shift handovers.'],
                    ],
                    'residents' => [
                        ['1-Tap Gate Call Approvals', 'Loud incoming gate calls that wake the Android app over the lock screen.'],
                        ['48-Hour Guest Gate Passes', '6-digit passcodes with automatic expiry and 1-tap WhatsApp sharing.'],
                        ['Domestic Help Directory', 'Track verified maids, drivers, and cooks with real-time gate status.'],
                        ['Community & Marketplace', 'Intra-society classifieds, lost & found, polls, events, and society handbook.'],
                    ],
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

                $ins = $this->db()->prepare(
                    'INSERT IGNORE INTO products (name, slug, tagline, description, image, features_json, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)'
                );
                $ins->execute([
                    'SecureGate',
                    'securegate',
                    'Residential Society & Gate Security Management System',
                    'Built by NexaQuare, SecureGate is an enterprise-grade, multi-tenant residential gated community and security terminal platform with Web Push PWA and a native Android App.',
                    'assets/images/securegate.png',
                    $sgFeatures,
                ]);
                SiteService::clearCache();
            }
            @file_put_contents($flagFile, date('c'));
        } catch (\Throwable $e) {
            // Do not block page rendering if cache dir is not writable
        }
    }
}
