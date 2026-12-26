<?php

declare(strict_types=1);

namespace App\Services;

use Core\Database;

final class SiteService
{
    public static function sharedData(): array
    {
        return CacheService::remember('site_shared_data', 300, static function (): array {
            $pdo = Database::connection();

            $settingsRows = $pdo->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
            $settings = [];
            foreach ($settingsRows as $r) {
                $settings[$r['setting_key']] = $r['setting_value'];
            }

            $navRows = $pdo->query(
                'SELECT * FROM navigation_items WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
            )->fetchAll();

            $headerNav = [];
            $childrenByParent = [];
            $footerQuick = [];
            $footerResources = [];

            foreach ($navRows as $item) {
                if ($item['location'] === 'header') {
                    if ($item['parent_id'] === null) {
                        $headerNav[$item['id']] = $item + ['children' => []];
                    } else {
                        $childrenByParent[$item['parent_id']][] = $item;
                    }
                } elseif ($item['location'] === 'footer_quick') {
                    $footerQuick[] = $item;
                } elseif ($item['location'] === 'footer_resources') {
                    $footerResources[] = $item;
                }
            }

            foreach ($childrenByParent as $pid => $kids) {
                if (isset($headerNav[$pid])) {
                    $headerNav[$pid]['children'] = $kids;
                }
            }

            // Keep Products dropdown dynamically synced with all active products
            $activeProducts = $pdo->query('SELECT name, slug FROM products WHERE is_active = 1 ORDER BY id ASC')->fetchAll();
            if ($activeProducts !== []) {
                foreach ($headerNav as $pid => $navItem) {
                    if (($navItem['url'] ?? '') === '/products' || strtolower((string) ($navItem['label'] ?? '')) === 'products') {
                        $headerNav[$pid]['children'] = array_map(static function (array $prod): array {
                            return [
                                'label' => (string) $prod['name'],
                                'url' => '/products/' . (string) $prod['slug'],
                            ];
                        }, $activeProducts);
                        break;
                    }
                }
            }

            $modRows = $pdo->query('SELECT slug, is_active FROM modules')->fetchAll();
            $activeModules = [];
            foreach ($modRows as $m) {
                $activeModules[$m['slug']] = (bool) $m['is_active'];
            }

            return [
                'settings' => $settings,
                'headerNav' => array_values($headerNav),
                'footerQuick' => $footerQuick,
                'footerResources' => $footerResources,
                'activeModules' => $activeModules,
            ];
        });
    }

    public static function clearCache(): void
    {
        CacheService::forget('site_shared_data');
    }
}
