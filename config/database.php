<?php
declare(strict_types=1);

/**
 * Dual-driver PDO database connection & automatic schema bootstrap for SOLAR LUCKNOW.
 *
 * Default driver: 'sqlite' (works out of the box via PHP PDO_SQLite with zero setup).
 * Optional MySQL mode: set SOLAR_DB_DRIVER=mysql (+ host/db/user/pass) and import database.sql.
 */
function solar_db_driver(): string
{
    return getenv('SOLAR_DB_DRIVER') ?: 'sqlite';
}

function solar_get_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $driver = solar_db_driver();

    if ($driver === 'mysql') {
        $host = getenv('SOLAR_MYSQL_HOST') ?: '127.0.0.1';
        $port = getenv('SOLAR_MYSQL_PORT') ?: '3306';
        $dbName = getenv('SOLAR_MYSQL_DB') ?: 'solar_lucknow';
        $user = getenv('SOLAR_MYSQL_USER') ?: 'root';
        $pass = getenv('SOLAR_MYSQL_PASS') ?: '';

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $dbName);
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    }

    $dbPath = getenv('SOLAR_LUCKNOW_DB_PATH') ?: dirname(__DIR__) . '/data/solar-lucknow.db';
    $dir = dirname($dbPath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $pdo = new PDO('sqlite:' . $dbPath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec('PRAGMA journal_mode = WAL;');
    $pdo->exec('PRAGMA foreign_keys = ON;');

    solar_ensure_sqlite_schema($pdo);

    return $pdo;
}

function solar_ensure_sqlite_schema(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS enquiries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            reference_code TEXT NOT NULL UNIQUE,
            full_name TEXT NOT NULL,
            mobile_number TEXT NOT NULL,
            email TEXT NOT NULL,
            city_or_pincode TEXT NOT NULL,
            property_type TEXT NOT NULL,
            monthly_bill TEXT NOT NULL,
            service_required TEXT NOT NULL,
            message TEXT NOT NULL DEFAULT '',
            source_page TEXT NOT NULL DEFAULT '/',
            status TEXT NOT NULL DEFAULT 'new',
            admin_notes TEXT NOT NULL DEFAULT '',
            updated_at TEXT NOT NULL DEFAULT '',
            created_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
        );

        CREATE TABLE IF NOT EXISTS site_settings (
            setting_key TEXT PRIMARY KEY,
            setting_value TEXT NOT NULL,
            updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
        );

        CREATE TABLE IF NOT EXISTS solutions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT NOT NULL UNIQUE,
            title TEXT NOT NULL,
            short_title TEXT NOT NULL,
            category TEXT NOT NULL,
            badge TEXT NOT NULL DEFAULT '',
            tagline TEXT NOT NULL,
            summary TEXT NOT NULL,
            image TEXT NOT NULL,
            image_alt TEXT NOT NULL,
            ideal_for_json TEXT NOT NULL,
            capacity_range TEXT NOT NULL,
            key_benefits_json TEXT NOT NULL,
            specs_json TEXT NOT NULL,
            process_steps_json TEXT NOT NULL,
            dedicated_route TEXT NOT NULL,
            seo_title TEXT NOT NULL,
            seo_description TEXT NOT NULL,
            sort_order INTEGER NOT NULL DEFAULT 0,
            is_active INTEGER NOT NULL DEFAULT 1,
            updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
        );

        CREATE TABLE IF NOT EXISTS projects (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT NOT NULL UNIQUE,
            title TEXT NOT NULL,
            category TEXT NOT NULL,
            location TEXT NOT NULL,
            zone_name TEXT NOT NULL DEFAULT 'Lucknow',
            postal_code TEXT NOT NULL DEFAULT '',
            latitude REAL NULL,
            longitude REAL NULL,
            installed_date TEXT NOT NULL DEFAULT '',
            capacity_label TEXT NOT NULL,
            system_type TEXT NOT NULL,
            highlights_json TEXT NOT NULL,
            summary TEXT NOT NULL,
            image TEXT NOT NULL,
            image_alt TEXT NOT NULL,
            is_placeholder INTEGER NOT NULL DEFAULT 1,
            sort_order INTEGER NOT NULL DEFAULT 0,
            is_active INTEGER NOT NULL DEFAULT 1,
            updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
        );

        CREATE TABLE IF NOT EXISTS testimonials (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            role_or_locality TEXT NOT NULL,
            system_badge TEXT NOT NULL,
            rating INTEGER NOT NULL DEFAULT 5,
            quote TEXT NOT NULL,
            avatar TEXT NOT NULL,
            avatar_alt TEXT NOT NULL,
            is_placeholder INTEGER NOT NULL DEFAULT 1,
            sort_order INTEGER NOT NULL DEFAULT 0,
            is_active INTEGER NOT NULL DEFAULT 1,
            updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
        );

        CREATE TABLE IF NOT EXISTS faqs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            category TEXT NOT NULL,
            question TEXT NOT NULL,
            answer TEXT NOT NULL,
            sort_order INTEGER NOT NULL DEFAULT 0,
            is_active INTEGER NOT NULL DEFAULT 1,
            updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
        );

        CREATE TABLE IF NOT EXISTS blog_posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT NOT NULL UNIQUE,
            title TEXT NOT NULL,
            category TEXT NOT NULL,
            read_time TEXT NOT NULL,
            published_label TEXT NOT NULL,
            excerpt TEXT NOT NULL,
            image TEXT NOT NULL,
            image_alt TEXT NOT NULL,
            author TEXT NOT NULL,
            seo_description TEXT NOT NULL,
            sections_json TEXT NOT NULL,
            is_published INTEGER NOT NULL DEFAULT 1,
            updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
        );

        CREATE TABLE IF NOT EXISTS admin_users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            display_name TEXT NOT NULL DEFAULT 'Administrator',
            is_default_password INTEGER NOT NULL DEFAULT 1,
            last_login_at TEXT NOT NULL DEFAULT '',
            created_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now')),
            updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
        );
    ");

    // Migrate earlier enquiries table if created before admin_notes/updated_at existed
    $cols = $pdo->query('PRAGMA table_info(enquiries)')->fetchAll();
    $colNames = array_column($cols, 'name');
    if (!in_array('admin_notes', $colNames, true)) {
        $pdo->exec("ALTER TABLE enquiries ADD COLUMN admin_notes TEXT NOT NULL DEFAULT ''");
    }
    if (!in_array('updated_at', $colNames, true)) {
        $pdo->exec("ALTER TABLE enquiries ADD COLUMN updated_at TEXT NOT NULL DEFAULT ''");
    }

    // Migrate earlier projects table if geo coordinates/zone columns do not yet exist
    $projCols = $pdo->query('PRAGMA table_info(projects)')->fetchAll();
    $projColNames = array_column($projCols, 'name');
    if (!in_array('zone_name', $projColNames, true)) {
        $pdo->exec("ALTER TABLE projects ADD COLUMN zone_name TEXT NOT NULL DEFAULT 'Lucknow'");
    }
    if (!in_array('postal_code', $projColNames, true)) {
        $pdo->exec("ALTER TABLE projects ADD COLUMN postal_code TEXT NOT NULL DEFAULT ''");
    }
    if (!in_array('latitude', $projColNames, true)) {
        $pdo->exec('ALTER TABLE projects ADD COLUMN latitude REAL NULL');
    }
    if (!in_array('longitude', $projColNames, true)) {
        $pdo->exec('ALTER TABLE projects ADD COLUMN longitude REAL NULL');
    }
    if (!in_array('installed_date', $projColNames, true)) {
        $pdo->exec("ALTER TABLE projects ADD COLUMN installed_date TEXT NOT NULL DEFAULT ''");
    }

    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_enquiries_created_at ON enquiries(created_at DESC);');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_enquiries_mobile ON enquiries(mobile_number);');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_enquiries_status ON enquiries(status);');
}

function solar_generate_reference_code(): string
{
    $datePart = gmdate('Ymd');
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $rand = '';
    for ($i = 0; $i < 4; $i++) {
        $rand .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return "SL-{$datePart}-{$rand}";
}

function solar_insert_enquiry(array $data): array
{
    $pdo = solar_get_db();
    $referenceCode = solar_generate_reference_code();
    $createdAt = gmdate('Y-m-d\TH:i:s\Z');

    $stmt = $pdo->prepare('
        INSERT INTO enquiries (
            reference_code,
            full_name,
            mobile_number,
            email,
            city_or_pincode,
            property_type,
            monthly_bill,
            service_required,
            message,
            source_page,
            created_at,
            updated_at
        ) VALUES (
            :reference_code,
            :full_name,
            :mobile_number,
            :email,
            :city_or_pincode,
            :property_type,
            :monthly_bill,
            :service_required,
            :message,
            :source_page,
            :created_at,
            :updated_at
        )
    ');

    $stmt->execute([
        ':reference_code' => $referenceCode,
        ':full_name' => $data['fullName'],
        ':mobile_number' => $data['mobileNumber'],
        ':email' => $data['email'],
        ':city_or_pincode' => $data['cityOrPincode'],
        ':property_type' => $data['propertyType'],
        ':monthly_bill' => $data['monthlyBill'],
        ':service_required' => $data['serviceRequired'],
        ':message' => $data['message'] ?? '',
        ':source_page' => $data['sourcePage'] ?? '/',
        ':created_at' => $createdAt,
        ':updated_at' => $createdAt,
    ]);

    return [
        'id' => (int) $pdo->lastInsertId(),
        'referenceCode' => $referenceCode,
        'createdAt' => $createdAt,
    ];
}

function solar_count_enquiries(): int
{
    $pdo = solar_get_db();
    $stmt = $pdo->query('SELECT COUNT(*) AS total FROM enquiries');
    $row = $stmt->fetch();
    return (int) ($row['total'] ?? 0);
}

function solar_list_enquiries(int $limit = 100, ?string $status = null, ?string $search = null, ?string $propertyType = null, ?string $serviceRequired = null): array
{
    $pdo = solar_get_db();
    $limit = max(1, min(1000, $limit));

    $where = [];
    $params = [];

    if ($status !== null && $status !== '' && $status !== 'all') {
        $where[] = 'status = :status';
        $params[':status'] = $status;
    }

    if ($propertyType !== null && $propertyType !== '' && $propertyType !== 'all') {
        $where[] = 'property_type = :property_type';
        $params[':property_type'] = $propertyType;
    }

    if ($serviceRequired !== null && $serviceRequired !== '' && $serviceRequired !== 'all') {
        $where[] = 'service_required = :service_required';
        $params[':service_required'] = $serviceRequired;
    }

    if ($search !== null && trim($search) !== '') {
        $q = '%' . trim($search) . '%';
        $where[] = '(reference_code LIKE :q1 OR full_name LIKE :q2 OR mobile_number LIKE :q3 OR email LIKE :q4 OR city_or_pincode LIKE :q5 OR service_required LIKE :q6)';
        $params[':q1'] = $q;
        $params[':q2'] = $q;
        $params[':q3'] = $q;
        $params[':q4'] = $q;
        $params[':q5'] = $q;
        $params[':q6'] = $q;
    }

    $sql = '
        SELECT
            id,
            reference_code AS referenceCode,
            full_name AS fullName,
            mobile_number AS mobileNumber,
            email,
            city_or_pincode AS cityOrPincode,
            property_type AS propertyType,
            monthly_bill AS monthlyBill,
            service_required AS serviceRequired,
            message,
            source_page AS sourcePage,
            status,
            admin_notes AS adminNotes,
            updated_at AS updatedAt,
            created_at AS createdAt
        FROM enquiries
    ';

    if (!empty($where)) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }

    $sql .= ' ORDER BY id DESC LIMIT :limit';

    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
