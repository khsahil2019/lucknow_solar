<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

/**
 * Ensures initial CMS settings, content tables, and default admin account are seeded idempotently.
 */
function solar_cms_bootstrap(): void
{
    static $bootstrapped = false;
    if ($bootstrapped) {
        return;
    }
    $bootstrapped = true;

    require_once __DIR__ . '/data.php';

    $pdo = solar_get_db();
    $now = gmdate('Y-m-d\TH:i:s\Z');

    // 1. Seed site_settings blocks if missing
    $defaultBiz = require dirname(__DIR__) . '/config/business.php';
    $seedSettings = [
        'brand_contact' => [
            'brand_name' => $defaultBiz['brand_name'],
            'brand_stylized' => $defaultBiz['brand_stylized'],
            'tagline' => $defaultBiz['tagline'],
            'domain' => $defaultBiz['domain'],
            'city' => $defaultBiz['city'],
            'state' => $defaultBiz['state'],
            'country' => $defaultBiz['country'],
            'discom' => $defaultBiz['discom'],
            'service_areas' => $defaultBiz['service_areas'],
            'contact' => $defaultBiz['contact'],
            'hours' => $defaultBiz['hours'],
            'socials' => $defaultBiz['socials'],
        ],
        'trust_metrics' => $defaultBiz['trust_metrics'],
        'pricing_guidelines' => $defaultBiz['pricing_guidelines'],
        'hero_content' => solar_default_hero_content(),
        'about_content' => solar_default_about_content(),
        'subsidy_content' => solar_default_subsidy_data(),
        'why_choose' => solar_default_why_choose(),
        'how_it_works' => solar_default_how_it_works(),
        'legal_content' => solar_default_legal_content(),
        'seo_defaults' => [
            'home_title' => 'LUCKNOW SOLAR | Best Rooftop Solar Company in Lucknow, Uttar Pradesh',
            'home_description' => 'Switch to solar in Lucknow with LUCKNOW SOLAR (lucknowsolar.in). Residential, commercial & industrial solar panel installation, calculator, MVVNL net metering & PM Surya Ghar subsidy help.',
            'keywords' => 'solar company in Lucknow, solar panel installation in Lucknow, best rooftop solar company in Lucknow, residential solar panels in Lucknow, commercial solar installation in Lucknow, solar subsidy assistance in Lucknow, solar system price in Lucknow',
        ],
    ];

    $existingKeys = $pdo->query('SELECT setting_key FROM site_settings')->fetchAll(PDO::FETCH_COLUMN);
    $insertSetting = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value, updated_at) VALUES (:k, :v, :u)');
    foreach ($seedSettings as $k => $val) {
        if (!in_array($k, $existingKeys, true)) {
            $insertSetting->execute([
                ':k' => $k,
                ':v' => json_encode($val, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                ':u' => $now,
            ]);
        }
    }

    // One-time migration renaming starter domain/brand to LUCKNOW SOLAR / lucknowsolar.in
    if (!in_array('rebrand_lucknowsolar_v1', $existingKeys, true)) {
        $bcRaw = $pdo->query("SELECT setting_value FROM site_settings WHERE setting_key = 'brand_contact'")->fetchColumn();
        if (is_string($bcRaw) && $bcRaw !== '') {
            $bc = json_decode($bcRaw, true);
            if (is_array($bc) && (($bc['domain'] ?? '') === 'https://solarlucknow.in' || ($bc['brand_name'] ?? '') === 'SOLAR LUCKNOW')) {
                $bc['brand_name'] = 'LUCKNOW SOLAR';
                $bc['brand_stylized'] = 'LucknowSolar';
                $bc['domain'] = 'https://lucknowsolar.in';
                if (($bc['contact']['email'] ?? '') === 'hello@solarlucknow.in') {
                    $bc['contact']['email'] = 'hello@lucknowsolar.in';
                }
                if (isset($bc['contact']['whatsapp_prefill']) && str_contains($bc['contact']['whatsapp_prefill'], 'Solar Lucknow')) {
                    $bc['contact']['whatsapp_prefill'] = 'Hello LucknowSolar team, I would like to request a free solar consultation and site assessment.';
                }
                $upd = $pdo->prepare("UPDATE site_settings SET setting_value = :v, updated_at = :u WHERE setting_key = 'brand_contact'");
                $upd->execute([
                    ':v' => json_encode($bc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    ':u' => $now,
                ]);
            }
        }
        $seoRaw = $pdo->query("SELECT setting_value FROM site_settings WHERE setting_key = 'seo_defaults'")->fetchColumn();
        if (is_string($seoRaw) && $seoRaw !== '' && str_contains($seoRaw, 'SOLAR LUCKNOW')) {
            $seoUpdated = str_replace('SOLAR LUCKNOW', 'LUCKNOW SOLAR', $seoRaw);
            $updSeo = $pdo->prepare("UPDATE site_settings SET setting_value = :v, updated_at = :u WHERE setting_key = 'seo_defaults'");
            $updSeo->execute([':v' => $seoUpdated, ':u' => $now]);
        }
        $heroRaw = $pdo->query("SELECT setting_value FROM site_settings WHERE setting_key = 'hero_content'")->fetchColumn();
        if (is_string($heroRaw) && $heroRaw !== '' && str_contains($heroRaw, 'SOLAR LUCKNOW')) {
            $heroUpdated = str_replace('SOLAR LUCKNOW', 'LUCKNOW SOLAR', $heroRaw);
            $updHero = $pdo->prepare("UPDATE site_settings SET setting_value = :v, updated_at = :u WHERE setting_key = 'hero_content'");
            $updHero->execute([':v' => $heroUpdated, ':u' => $now]);
        }
        $insertSetting->execute([
            ':k' => 'rebrand_lucknowsolar_v1',
            ':v' => 'true',
            ':u' => $now,
        ]);
    }

    // 2. Seed solutions if empty
    if ((int) $pdo->query('SELECT COUNT(*) FROM solutions')->fetchColumn() === 0) {
        $stmt = $pdo->prepare('
            INSERT INTO solutions (
                slug, title, short_title, category, badge, tagline, summary, image, image_alt,
                ideal_for_json, capacity_range, key_benefits_json, specs_json, process_steps_json,
                dedicated_route, seo_title, seo_description, sort_order, is_active, updated_at
            ) VALUES (
                :slug, :title, :short_title, :category, :badge, :tagline, :summary, :image, :image_alt,
                :ideal_for, :capacity_range, :key_benefits, :specs, :process_steps,
                :dedicated_route, :seo_title, :seo_description, :sort_order, 1, :updated_at
            )
        ');
        foreach (solar_default_solutions() as $idx => $s) {
            $stmt->execute([
                ':slug' => $s['slug'],
                ':title' => $s['title'],
                ':short_title' => $s['short_title'],
                ':category' => $s['category'],
                ':badge' => $s['badge'],
                ':tagline' => $s['tagline'],
                ':summary' => $s['summary'],
                ':image' => $s['image'],
                ':image_alt' => $s['image_alt'],
                ':ideal_for' => json_encode($s['ideal_for'], JSON_UNESCAPED_UNICODE),
                ':capacity_range' => $s['capacity_range'],
                ':key_benefits' => json_encode($s['key_benefits'], JSON_UNESCAPED_UNICODE),
                ':specs' => json_encode($s['specs'], JSON_UNESCAPED_UNICODE),
                ':process_steps' => json_encode($s['process_steps'], JSON_UNESCAPED_UNICODE),
                ':dedicated_route' => $s['dedicated_route'],
                ':seo_title' => $s['seo_title'],
                ':seo_description' => $s['seo_description'],
                ':sort_order' => $idx + 1,
                ':updated_at' => $now,
            ]);
        }
    }

    // 3. Seed projects if empty (or migrate initial placeholder-only seed to real GPS site photos once)
    $projectCount = (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn();
    $shouldSeedRealSites = $projectCount === 0;
    if (!$shouldSeedRealSites && !in_array('real_sites_gallery_v1', $existingKeys, true)) {
        $customProjectsCount = (int) $pdo->query("SELECT COUNT(*) FROM projects WHERE slug NOT LIKE 'proj-%'")->fetchColumn();
        if ($customProjectsCount === 0) {
            $pdo->exec('DELETE FROM projects');
            $shouldSeedRealSites = true;
        }
        $insertSetting->execute([
            ':k' => 'real_sites_gallery_v1',
            ':v' => 'true',
            ':u' => $now,
        ]);
    } elseif ($shouldSeedRealSites && !in_array('real_sites_gallery_v1', $existingKeys, true)) {
        $insertSetting->execute([
            ':k' => 'real_sites_gallery_v1',
            ':v' => 'true',
            ':u' => $now,
        ]);
    }

    if ($shouldSeedRealSites) {
        $stmt = $pdo->prepare('
            INSERT INTO projects (
                slug, title, category, location, zone_name, postal_code, latitude, longitude, installed_date,
                capacity_label, system_type, highlights_json, summary, image, image_alt, is_placeholder, sort_order, is_active, updated_at
            ) VALUES (
                :slug, :title, :category, :location, :zone_name, :postal_code, :latitude, :longitude, :installed_date,
                :capacity_label, :system_type, :highlights, :summary, :image, :image_alt, :is_placeholder, :sort_order, 1, :updated_at
            )
        ');
        foreach (solar_default_projects() as $idx => $p) {
            $stmt->execute([
                ':slug' => $p['slug'],
                ':title' => $p['title'],
                ':category' => $p['category'],
                ':location' => $p['location'],
                ':zone_name' => $p['zone_name'] ?? 'Lucknow',
                ':postal_code' => $p['postal_code'] ?? '',
                ':latitude' => $p['latitude'] ?? null,
                ':longitude' => $p['longitude'] ?? null,
                ':installed_date' => $p['installed_date'] ?? '',
                ':capacity_label' => $p['capacity_label'],
                ':system_type' => $p['system_type'],
                ':highlights' => json_encode($p['highlights'], JSON_UNESCAPED_UNICODE),
                ':summary' => $p['summary'],
                ':image' => $p['image'],
                ':image_alt' => $p['image_alt'],
                ':is_placeholder' => !empty($p['is_placeholder']) ? 1 : 0,
                ':sort_order' => $idx + 1,
                ':updated_at' => $now,
            ]);
        }
    }

    // 4. Seed testimonials if empty
    if ((int) $pdo->query('SELECT COUNT(*) FROM testimonials')->fetchColumn() === 0) {
        $stmt = $pdo->prepare('
            INSERT INTO testimonials (
                name, role_or_locality, system_badge, rating, quote, avatar, avatar_alt,
                is_placeholder, sort_order, is_active, updated_at
            ) VALUES (
                :name, :role_or_locality, :system_badge, :rating, :quote, :avatar, :avatar_alt,
                :is_placeholder, :sort_order, 1, :updated_at
            )
        ');
        foreach (solar_default_testimonials() as $idx => $t) {
            $stmt->execute([
                ':name' => $t['name'],
                ':role_or_locality' => $t['role_or_locality'],
                ':system_badge' => $t['system_badge'],
                ':rating' => (int) $t['rating'],
                ':quote' => $t['quote'],
                ':avatar' => $t['avatar'],
                ':avatar_alt' => $t['avatar_alt'],
                ':is_placeholder' => !empty($t['is_placeholder']) ? 1 : 0,
                ':sort_order' => $idx + 1,
                ':updated_at' => $now,
            ]);
        }
    }

    // 5. Seed FAQs if empty
    if ((int) $pdo->query('SELECT COUNT(*) FROM faqs')->fetchColumn() === 0) {
        $stmt = $pdo->prepare('
            INSERT INTO faqs (category, question, answer, sort_order, is_active, updated_at)
            VALUES (:category, :question, :answer, :sort_order, 1, :updated_at)
        ');
        foreach (solar_default_faqs() as $idx => $f) {
            $stmt->execute([
                ':category' => $f['category'],
                ':question' => $f['question'],
                ':answer' => $f['answer'],
                ':sort_order' => $idx + 1,
                ':updated_at' => $now,
            ]);
        }
    }

    // 6. Seed blog posts if empty
    if ((int) $pdo->query('SELECT COUNT(*) FROM blog_posts')->fetchColumn() === 0) {
        $stmt = $pdo->prepare('
            INSERT INTO blog_posts (
                slug, title, category, read_time, published_label, excerpt, image, image_alt,
                author, seo_description, sections_json, is_published, updated_at
            ) VALUES (
                :slug, :title, :category, :read_time, :published_label, :excerpt, :image, :image_alt,
                :author, :seo_description, :sections, 1, :updated_at
            )
        ');
        foreach (solar_default_blog_posts() as $b) {
            $stmt->execute([
                ':slug' => $b['slug'],
                ':title' => $b['title'],
                ':category' => $b['category'],
                ':read_time' => $b['read_time'],
                ':published_label' => $b['published_label'],
                ':excerpt' => $b['excerpt'],
                ':image' => $b['image'],
                ':image_alt' => $b['image_alt'],
                ':author' => $b['author'],
                ':seo_description' => $b['seo_description'],
                ':sections' => json_encode($b['sections'], JSON_UNESCAPED_UNICODE),
                ':updated_at' => $now,
            ]);
        }
    }

    // 7. Seed initial admin user if empty
    if ((int) $pdo->query('SELECT COUNT(*) FROM admin_users')->fetchColumn() === 0) {
        $defaultUser = getenv('SOLAR_ADMIN_USER') ?: 'admin';
        $defaultPass = getenv('SOLAR_ADMIN_PASS') ?: 'SolarLucknow@2027';
        $isCustomPass = getenv('SOLAR_ADMIN_PASS') ? 0 : 1;

        $stmt = $pdo->prepare('
            INSERT INTO admin_users (username, password_hash, display_name, is_default_password, created_at, updated_at)
            VALUES (:u, :h, :d, :def, :c, :up)
        ');
        $stmt->execute([
            ':u' => $defaultUser,
            ':h' => password_hash($defaultPass, PASSWORD_DEFAULT),
            ':d' => 'LUCKNOW SOLAR Admin',
            ':def' => $isCustomPass,
            ':c' => $now,
            ':up' => $now,
        ]);
    }
}

function solar_get_setting(string $key, mixed $fallback = null): mixed
{
    static $cache = [];
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }

    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $stmt = $pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key = :k LIMIT 1');
    $stmt->execute([':k' => $key]);
    $raw = $stmt->fetchColumn();
    if ($raw === false) {
        return $fallback;
    }
    $decoded = json_decode((string) $raw, true);
    $cache[$key] = is_array($decoded) ? $decoded : $fallback;
    return $cache[$key];
}

function solar_save_setting(string $key, mixed $value): void
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $now = gmdate('Y-m-d\TH:i:s\Z');
    $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $stmt = $pdo->prepare('
        INSERT INTO site_settings (setting_key, setting_value, updated_at)
        VALUES (:k, :v, :u)
        ON CONFLICT(setting_key) DO UPDATE SET
            setting_value = excluded.setting_value,
            updated_at = excluded.updated_at
    ');

    if (solar_db_driver() === 'mysql') {
        $stmt = $pdo->prepare('
            INSERT INTO site_settings (setting_key, setting_value, updated_at)
            VALUES (:k, :v, :u)
            ON DUPLICATE KEY UPDATE
                setting_value = VALUES(setting_value),
                updated_at = VALUES(updated_at)
        ');
    }

    $stmt->execute([':k' => $key, ':v' => $json, ':u' => $now]);
}

function solar_get_live_config(): array
{
    $defaultBiz = require dirname(__DIR__) . '/config/business.php';
    $brand = solar_get_setting('brand_contact', []);
    $metrics = solar_get_setting('trust_metrics', $defaultBiz['trust_metrics']);
    $pricing = solar_get_setting('pricing_guidelines', $defaultBiz['pricing_guidelines']);
    $hero = solar_get_setting('hero_content', solar_default_hero_content());
    $about = solar_get_setting('about_content', solar_default_about_content());
    $legal = solar_get_setting('legal_content', solar_default_legal_content());
    $seo = solar_get_setting('seo_defaults', []);

    return [
        'brand_name' => $brand['brand_name'] ?? $defaultBiz['brand_name'],
        'brand_stylized' => $brand['brand_stylized'] ?? $defaultBiz['brand_stylized'],
        'tagline' => $brand['tagline'] ?? $defaultBiz['tagline'],
        'domain' => $brand['domain'] ?? $defaultBiz['domain'],
        'city' => $brand['city'] ?? $defaultBiz['city'],
        'state' => $brand['state'] ?? $defaultBiz['state'],
        'country' => $brand['country'] ?? $defaultBiz['country'],
        'discom' => $brand['discom'] ?? $defaultBiz['discom'],
        'service_areas' => $brand['service_areas'] ?? $defaultBiz['service_areas'],
        'contact' => array_merge($defaultBiz['contact'], $brand['contact'] ?? []),
        'hours' => array_merge($defaultBiz['hours'], $brand['hours'] ?? []),
        'socials' => $brand['socials'] ?? $defaultBiz['socials'],
        'trust_metrics' => is_array($metrics) ? $metrics : $defaultBiz['trust_metrics'],
        'pricing_guidelines' => array_merge($defaultBiz['pricing_guidelines'], is_array($pricing) ? $pricing : []),
        'hero' => array_merge(solar_default_hero_content(), is_array($hero) ? $hero : []),
        'about' => array_merge(solar_default_about_content(), is_array($about) ? $about : []),
        'legal' => array_merge(solar_default_legal_content(), is_array($legal) ? $legal : []),
        'seo' => $seo,
    ];
}

function solar_hydrate_solution(array $row): array
{
    return [
        'id' => (int) $row['id'],
        'slug' => $row['slug'],
        'title' => $row['title'],
        'short_title' => $row['short_title'],
        'category' => $row['category'],
        'badge' => $row['badge'],
        'tagline' => $row['tagline'],
        'summary' => $row['summary'],
        'image' => $row['image'],
        'image_alt' => $row['image_alt'],
        'ideal_for' => json_decode($row['ideal_for_json'], true) ?: [],
        'capacity_range' => $row['capacity_range'],
        'key_benefits' => json_decode($row['key_benefits_json'], true) ?: [],
        'specs' => json_decode($row['specs_json'], true) ?: [],
        'process_steps' => json_decode($row['process_steps_json'], true) ?: [],
        'dedicated_route' => $row['dedicated_route'],
        'seo_title' => $row['seo_title'],
        'seo_description' => $row['seo_description'],
        'sort_order' => (int) $row['sort_order'],
        'is_active' => (bool) $row['is_active'],
    ];
}

function solar_get_live_solutions(bool $includeInactive = false): array
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $sql = 'SELECT * FROM solutions' . ($includeInactive ? '' : ' WHERE is_active = 1') . ' ORDER BY sort_order ASC, id ASC';
    $rows = $pdo->query($sql)->fetchAll();
    return array_map('solar_hydrate_solution', $rows);
}

function solar_find_live_solution(string $slug): ?array
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $stmt = $pdo->prepare('SELECT * FROM solutions WHERE slug = :s AND is_active = 1 LIMIT 1');
    $stmt->execute([':s' => $slug]);
    $row = $stmt->fetch();
    return $row ? solar_hydrate_solution($row) : null;
}

function solar_find_live_solution_by_route_or_slug(string $route, string $fallbackSlug): ?array
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $stmt = $pdo->prepare('SELECT * FROM solutions WHERE (dedicated_route = :r OR slug = :s) AND is_active = 1 ORDER BY sort_order ASC LIMIT 1');
    $stmt->execute([':r' => $route, ':s' => $fallbackSlug]);
    $row = $stmt->fetch();
    return $row ? solar_hydrate_solution($row) : null;
}

function solar_find_live_solution_by_id(int $id): ?array
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $stmt = $pdo->prepare('SELECT * FROM solutions WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ? solar_hydrate_solution($row) : null;
}

function solar_upsert_solution(?int $id, array $data): int
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $now = gmdate('Y-m-d\TH:i:s\Z');

    $params = [
        ':slug' => $data['slug'],
        ':title' => $data['title'],
        ':short_title' => $data['short_title'],
        ':category' => $data['category'],
        ':badge' => $data['badge'],
        ':tagline' => $data['tagline'],
        ':summary' => $data['summary'],
        ':image' => $data['image'],
        ':image_alt' => $data['image_alt'],
        ':ideal_for' => json_encode($data['ideal_for'], JSON_UNESCAPED_UNICODE),
        ':capacity_range' => $data['capacity_range'],
        ':key_benefits' => json_encode($data['key_benefits'], JSON_UNESCAPED_UNICODE),
        ':specs' => json_encode($data['specs'], JSON_UNESCAPED_UNICODE),
        ':process_steps' => json_encode($data['process_steps'], JSON_UNESCAPED_UNICODE),
        ':dedicated_route' => $data['dedicated_route'],
        ':seo_title' => $data['seo_title'],
        ':seo_description' => $data['seo_description'],
        ':sort_order' => (int) ($data['sort_order'] ?? 0),
        ':is_active' => !empty($data['is_active']) ? 1 : 0,
        ':updated_at' => $now,
    ];

    if ($id && $id > 0) {
        $params[':id'] = $id;
        $stmt = $pdo->prepare('
            UPDATE solutions SET
                slug = :slug, title = :title, short_title = :short_title, category = :category,
                badge = :badge, tagline = :tagline, summary = :summary, image = :image,
                image_alt = :image_alt, ideal_for_json = :ideal_for, capacity_range = :capacity_range,
                key_benefits_json = :key_benefits, specs_json = :specs, process_steps_json = :process_steps,
                dedicated_route = :dedicated_route, seo_title = :seo_title, seo_description = :seo_description,
                sort_order = :sort_order, is_active = :is_active, updated_at = :updated_at
            WHERE id = :id
        ');
        $stmt->execute($params);
        return $id;
    }

    $stmt = $pdo->prepare('
        INSERT INTO solutions (
            slug, title, short_title, category, badge, tagline, summary, image, image_alt,
            ideal_for_json, capacity_range, key_benefits_json, specs_json, process_steps_json,
            dedicated_route, seo_title, seo_description, sort_order, is_active, updated_at
        ) VALUES (
            :slug, :title, :short_title, :category, :badge, :tagline, :summary, :image, :image_alt,
            :ideal_for, :capacity_range, :key_benefits, :specs, :process_steps,
            :dedicated_route, :seo_title, :seo_description, :sort_order, :is_active, :updated_at
        )
    ');
    $stmt->execute($params);
    return (int) $pdo->lastInsertId();
}

function solar_delete_solution(int $id): void
{
    $pdo = solar_get_db();
    $stmt = $pdo->prepare('DELETE FROM solutions WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function solar_get_live_projects(bool $includeInactive = false): array
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $sql = 'SELECT * FROM projects' . ($includeInactive ? '' : ' WHERE is_active = 1') . ' ORDER BY sort_order ASC, id ASC';
    $rows = $pdo->query($sql)->fetchAll();
    return array_map(fn ($r) => [
        'id' => (int) $r['id'],
        'slug' => $r['slug'],
        'title' => $r['title'],
        'category' => $r['category'],
        'location' => $r['location'],
        'zone_name' => $r['zone_name'] ?? 'Lucknow',
        'postal_code' => $r['postal_code'] ?? '',
        'latitude' => isset($r['latitude']) && $r['latitude'] !== null && $r['latitude'] !== '' ? (float) $r['latitude'] : null,
        'longitude' => isset($r['longitude']) && $r['longitude'] !== null && $r['longitude'] !== '' ? (float) $r['longitude'] : null,
        'installed_date' => $r['installed_date'] ?? '',
        'capacity_label' => $r['capacity_label'],
        'system_type' => $r['system_type'],
        'highlights' => json_decode($r['highlights_json'], true) ?: [],
        'summary' => $r['summary'],
        'image' => $r['image'],
        'image_alt' => $r['image_alt'],
        'is_placeholder' => (bool) $r['is_placeholder'],
        'sort_order' => (int) $r['sort_order'],
        'is_active' => (bool) $r['is_active'],
    ], $rows);
}

function solar_upsert_project(?int $id, array $data): int
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $now = gmdate('Y-m-d\TH:i:s\Z');

    $latVal = isset($data['latitude']) && $data['latitude'] !== '' && $data['latitude'] !== null ? (float) $data['latitude'] : null;
    $lngVal = isset($data['longitude']) && $data['longitude'] !== '' && $data['longitude'] !== null ? (float) $data['longitude'] : null;

    $params = [
        ':slug' => $data['slug'],
        ':title' => $data['title'],
        ':category' => $data['category'],
        ':location' => $data['location'],
        ':zone_name' => $data['zone_name'] ?? 'Lucknow',
        ':postal_code' => $data['postal_code'] ?? '',
        ':latitude' => $latVal,
        ':longitude' => $lngVal,
        ':installed_date' => $data['installed_date'] ?? '',
        ':capacity_label' => $data['capacity_label'],
        ':system_type' => $data['system_type'],
        ':highlights' => json_encode($data['highlights'], JSON_UNESCAPED_UNICODE),
        ':summary' => $data['summary'],
        ':image' => $data['image'],
        ':image_alt' => $data['image_alt'],
        ':is_placeholder' => !empty($data['is_placeholder']) ? 1 : 0,
        ':sort_order' => (int) ($data['sort_order'] ?? 0),
        ':is_active' => !empty($data['is_active']) ? 1 : 0,
        ':updated_at' => $now,
    ];

    if ($id && $id > 0) {
        $params[':id'] = $id;
        $stmt = $pdo->prepare('
            UPDATE projects SET
                slug = :slug, title = :title, category = :category, location = :location,
                zone_name = :zone_name, postal_code = :postal_code, latitude = :latitude,
                longitude = :longitude, installed_date = :installed_date,
                capacity_label = :capacity_label, system_type = :system_type, highlights_json = :highlights,
                summary = :summary, image = :image, image_alt = :image_alt,
                is_placeholder = :is_placeholder, sort_order = :sort_order, is_active = :is_active,
                updated_at = :updated_at
            WHERE id = :id
        ');
        $stmt->execute($params);
        return $id;
    }

    $stmt = $pdo->prepare('
        INSERT INTO projects (
            slug, title, category, location, zone_name, postal_code, latitude, longitude, installed_date,
            capacity_label, system_type, highlights_json, summary, image, image_alt, is_placeholder, sort_order, is_active, updated_at
        ) VALUES (
            :slug, :title, :category, :location, :zone_name, :postal_code, :latitude, :longitude, :installed_date,
            :capacity_label, :system_type, :highlights, :summary, :image, :image_alt, :is_placeholder, :sort_order, :is_active, :updated_at
        )
    ');
    $stmt->execute($params);
    return (int) $pdo->lastInsertId();
}

function solar_delete_project(int $id): void
{
    $pdo = solar_get_db();
    $stmt = $pdo->prepare('DELETE FROM projects WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function solar_get_live_testimonials(bool $includeInactive = false): array
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $sql = 'SELECT * FROM testimonials' . ($includeInactive ? '' : ' WHERE is_active = 1') . ' ORDER BY sort_order ASC, id ASC';
    $rows = $pdo->query($sql)->fetchAll();
    return array_map(fn ($r) => [
        'id' => (int) $r['id'],
        'name' => $r['name'],
        'role_or_locality' => $r['role_or_locality'],
        'system_badge' => $r['system_badge'],
        'rating' => (int) $r['rating'],
        'quote' => $r['quote'],
        'avatar' => $r['avatar'],
        'avatar_alt' => $r['avatar_alt'],
        'is_placeholder' => (bool) $r['is_placeholder'],
        'sort_order' => (int) $r['sort_order'],
        'is_active' => (bool) $r['is_active'],
    ], $rows);
}

function solar_upsert_testimonial(?int $id, array $data): int
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $now = gmdate('Y-m-d\TH:i:s\Z');

    $params = [
        ':name' => $data['name'],
        ':role_or_locality' => $data['role_or_locality'],
        ':system_badge' => $data['system_badge'],
        ':rating' => max(1, min(5, (int) ($data['rating'] ?? 5))),
        ':quote' => $data['quote'],
        ':avatar' => $data['avatar'],
        ':avatar_alt' => $data['avatar_alt'],
        ':is_placeholder' => !empty($data['is_placeholder']) ? 1 : 0,
        ':sort_order' => (int) ($data['sort_order'] ?? 0),
        ':is_active' => !empty($data['is_active']) ? 1 : 0,
        ':updated_at' => $now,
    ];

    if ($id && $id > 0) {
        $params[':id'] = $id;
        $stmt = $pdo->prepare('
            UPDATE testimonials SET
                name = :name, role_or_locality = :role_or_locality, system_badge = :system_badge,
                rating = :rating, quote = :quote, avatar = :avatar, avatar_alt = :avatar_alt,
                is_placeholder = :is_placeholder, sort_order = :sort_order, is_active = :is_active,
                updated_at = :updated_at
            WHERE id = :id
        ');
        $stmt->execute($params);
        return $id;
    }

    $stmt = $pdo->prepare('
        INSERT INTO testimonials (
            name, role_or_locality, system_badge, rating, quote, avatar, avatar_alt,
            is_placeholder, sort_order, is_active, updated_at
        ) VALUES (
            :name, :role_or_locality, :system_badge, :rating, :quote, :avatar, :avatar_alt,
            :is_placeholder, :sort_order, :is_active, :updated_at
        )
    ');
    $stmt->execute($params);
    return (int) $pdo->lastInsertId();
}

function solar_delete_testimonial(int $id): void
{
    $pdo = solar_get_db();
    $stmt = $pdo->prepare('DELETE FROM testimonials WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function solar_get_live_faqs(bool $includeInactive = false): array
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $sql = 'SELECT * FROM faqs' . ($includeInactive ? '' : ' WHERE is_active = 1') . ' ORDER BY sort_order ASC, id ASC';
    $rows = $pdo->query($sql)->fetchAll();
    return array_map(fn ($r) => [
        'id' => (int) $r['id'],
        'category' => $r['category'],
        'question' => $r['question'],
        'answer' => $r['answer'],
        'sort_order' => (int) $r['sort_order'],
        'is_active' => (bool) $r['is_active'],
    ], $rows);
}

function solar_upsert_faq(?int $id, array $data): int
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $now = gmdate('Y-m-d\TH:i:s\Z');

    $params = [
        ':category' => $data['category'],
        ':question' => $data['question'],
        ':answer' => $data['answer'],
        ':sort_order' => (int) ($data['sort_order'] ?? 0),
        ':is_active' => !empty($data['is_active']) ? 1 : 0,
        ':updated_at' => $now,
    ];

    if ($id && $id > 0) {
        $params[':id'] = $id;
        $stmt = $pdo->prepare('
            UPDATE faqs SET
                category = :category, question = :question, answer = :answer,
                sort_order = :sort_order, is_active = :is_active, updated_at = :updated_at
            WHERE id = :id
        ');
        $stmt->execute($params);
        return $id;
    }

    $stmt = $pdo->prepare('
        INSERT INTO faqs (category, question, answer, sort_order, is_active, updated_at)
        VALUES (:category, :question, :answer, :sort_order, :is_active, :updated_at)
    ');
    $stmt->execute($params);
    return (int) $pdo->lastInsertId();
}

function solar_delete_faq(int $id): void
{
    $pdo = solar_get_db();
    $stmt = $pdo->prepare('DELETE FROM faqs WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function solar_hydrate_blog_post(array $r): array
{
    return [
        'id' => (int) $r['id'],
        'slug' => $r['slug'],
        'title' => $r['title'],
        'category' => $r['category'],
        'read_time' => $r['read_time'],
        'published_label' => $r['published_label'],
        'excerpt' => $r['excerpt'],
        'image' => $r['image'],
        'image_alt' => $r['image_alt'],
        'author' => $r['author'],
        'seo_description' => $r['seo_description'],
        'sections' => json_decode($r['sections_json'], true) ?: [],
        'is_published' => (bool) $r['is_published'],
    ];
}

function solar_get_live_blog_posts(bool $includeDrafts = false): array
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $sql = 'SELECT * FROM blog_posts' . ($includeDrafts ? '' : ' WHERE is_published = 1') . ' ORDER BY id ASC';
    $rows = $pdo->query($sql)->fetchAll();
    return array_map('solar_hydrate_blog_post', $rows);
}

function solar_find_live_blog_post(string $slug, bool $includeDrafts = false): ?array
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $sql = 'SELECT * FROM blog_posts WHERE slug = :s' . ($includeDrafts ? '' : ' AND is_published = 1') . ' LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':s' => $slug]);
    $row = $stmt->fetch();
    return $row ? solar_hydrate_blog_post($row) : null;
}

function solar_upsert_blog_post(?int $id, array $data): int
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $now = gmdate('Y-m-d\TH:i:s\Z');

    $params = [
        ':slug' => $data['slug'],
        ':title' => $data['title'],
        ':category' => $data['category'],
        ':read_time' => $data['read_time'],
        ':published_label' => $data['published_label'],
        ':excerpt' => $data['excerpt'],
        ':image' => $data['image'],
        ':image_alt' => $data['image_alt'],
        ':author' => $data['author'],
        ':seo_description' => $data['seo_description'],
        ':sections' => json_encode($data['sections'], JSON_UNESCAPED_UNICODE),
        ':is_published' => !empty($data['is_published']) ? 1 : 0,
        ':updated_at' => $now,
    ];

    if ($id && $id > 0) {
        $params[':id'] = $id;
        $stmt = $pdo->prepare('
            UPDATE blog_posts SET
                slug = :slug, title = :title, category = :category, read_time = :read_time,
                published_label = :published_label, excerpt = :excerpt, image = :image,
                image_alt = :image_alt, author = :author, seo_description = :seo_description,
                sections_json = :sections, is_published = :is_published, updated_at = :updated_at
            WHERE id = :id
        ');
        $stmt->execute($params);
        return $id;
    }

    $stmt = $pdo->prepare('
        INSERT INTO blog_posts (
            slug, title, category, read_time, published_label, excerpt, image, image_alt,
            author, seo_description, sections_json, is_published, updated_at
        ) VALUES (
            :slug, :title, :category, :read_time, :published_label, :excerpt, :image, :image_alt,
            :author, :seo_description, :sections, :is_published, :updated_at
        )
    ');
    $stmt->execute($params);
    return (int) $pdo->lastInsertId();
}

function solar_delete_blog_post(int $id): void
{
    $pdo = solar_get_db();
    $stmt = $pdo->prepare('DELETE FROM blog_posts WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function solar_get_live_subsidy_data(): array
{
    return solar_get_setting('subsidy_content', solar_default_subsidy_data());
}

function solar_get_live_why_choose(): array
{
    return solar_get_setting('why_choose', solar_default_why_choose());
}

function solar_get_live_how_it_works(): array
{
    return solar_get_setting('how_it_works', solar_default_how_it_works());
}

function solar_update_enquiry(int $id, string $status, string $notes): void
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $stmt = $pdo->prepare('UPDATE enquiries SET status = :st, admin_notes = :notes, updated_at = :u WHERE id = :id');
    $stmt->execute([
        ':st' => $status,
        ':notes' => $notes,
        ':u' => gmdate('Y-m-d\TH:i:s\Z'),
        ':id' => $id,
    ]);
}

function solar_delete_enquiry(int $id): void
{
    solar_cms_bootstrap();
    $pdo = solar_get_db();
    $stmt = $pdo->prepare('DELETE FROM enquiries WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function solar_slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-') ?: 'item-' . time();
}

function solar_parse_lines(string $text): array
{
    $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
    $out = [];
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed !== '') {
            $out[] = $trimmed;
        }
    }
    return $out;
}

function solar_handle_image_upload(array $file, string $prefix = 'media'): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => false, 'none' => true];
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'File upload error code: ' . (int) $file['error']];
    }
    $size = (int) ($file['size'] ?? 0);
    if ($size <= 0 || $size > 5 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image file must be under 5 MB.'];
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    if (!is_uploaded_file($tmpPath) && !is_file($tmpPath)) {
        return ['ok' => false, 'error' => 'Invalid upload source.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmpPath);
    $extMap = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($extMap[$mime])) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, and WebP images are permitted.'];
    }
    if (@getimagesize($tmpPath) === false) {
        return ['ok' => false, 'error' => 'Uploaded file is not a valid image.'];
    }

    $uploadDir = dirname(__DIR__) . '/assets/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $safePrefix = solar_slugify($prefix);
    $filename = $safePrefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $extMap[$mime];
    $dest = $uploadDir . '/' . $filename;

    $moved = is_uploaded_file($tmpPath)
        ? move_uploaded_file($tmpPath, $dest)
        : rename($tmpPath, $dest);

    if (!$moved) {
        return ['ok' => false, 'error' => 'Failed to move uploaded file into assets/uploads/.'];
    }

    return [
        'ok' => true,
        'path' => 'uploads/' . $filename,
        'filename' => $filename,
    ];
}

function solar_list_media_assets(): array
{
    $assets = [];
    foreach (['sites', 'images', 'uploads'] as $sub) {
        $dir = dirname(__DIR__) . '/assets/' . $sub;
        if (!is_dir($dir)) {
            continue;
        }
        $files = scandir($dir) ?: [];
        foreach ($files as $f) {
            if ($f === '.' || $f === '..' || str_starts_with($f, '.')) {
                continue;
            }
            if (preg_match('/\.(jpg|jpeg|png|webp|svg)$/i', $f)) {
                $full = $dir . '/' . $f;
                $assets[] = [
                    'path' => $sub . '/' . $f,
                    'folder' => $sub,
                    'filename' => $f,
                    'size_kb' => max(1, (int) round(filesize($full) / 1024)),
                ];
            }
        }
    }
    return $assets;
}
