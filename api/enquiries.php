<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/data.php';

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if ($method === 'GET') {
    $adminToken = getenv('ADMIN_API_TOKEN') ?: '';
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if ($adminToken === '' || $authHeader !== 'Bearer ' . $adminToken) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'error' => 'Authorization required to read stored customer enquiries.',
        ]);
        exit;
    }

    try {
        $enquiries = solar_list_enquiries(100);
        echo json_encode([
            'success' => true,
            'driver' => solar_db_driver(),
            'count' => count($enquiries),
            'enquiries' => $enquiries,
        ]);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Failed to read enquiries from database.',
        ]);
    }
    exit;
}

if ($method !== 'POST') {
    http_response_code(405);
    header('Allow: GET, POST');
    echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
    exit;
}

$rawBody = file_get_contents('php://input');
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$payload = null;

if (stripos($contentType, 'application/json') !== false) {
    $decoded = json_decode((string) $rawBody, true);
    if (!is_array($decoded)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid JSON request payload.']);
        exit;
    }
    $payload = $decoded;
} else {
    $payload = $_POST;
}

$fullName = trim((string) ($payload['fullName'] ?? ''));
$rawMobile = trim((string) ($payload['mobileNumber'] ?? ''));
$cleanMobile = preg_replace('/[\s\-()]/', '', $rawMobile) ?? '';
$cleanMobile = preg_replace('/^(\+91|91|0)/', '', $cleanMobile) ?? '';
$email = trim((string) ($payload['email'] ?? ''));
$cityOrPincode = trim((string) ($payload['cityOrPincode'] ?? ''));
$propertyType = trim((string) ($payload['propertyType'] ?? ''));
$monthlyBill = trim((string) ($payload['monthlyBill'] ?? ''));
$serviceRequired = trim((string) ($payload['serviceRequired'] ?? ''));
$message = trim((string) ($payload['message'] ?? ''));
$sourcePage = trim((string) ($payload['sourcePage'] ?? '/'));
$websiteHoneypot = (string) ($payload['website'] ?? '');

// Reject bots filling the hidden honeypot field
if ($websiteHoneypot !== '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Automated submission detected.']);
    exit;
}

$fieldErrors = [];

if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100) {
    $fieldErrors['fullName'] = 'Please enter your full name (at least 2 characters).';
}

if (!preg_match('/^[6-9]\d{9}$/', $cleanMobile)) {
    $fieldErrors['mobileNumber'] = 'Enter a valid 10-digit Indian mobile number starting with 6–9.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    $fieldErrors['email'] = 'Enter a valid email address (e.g. name@example.com).';
}

if (mb_strlen($cityOrPincode) < 2 || mb_strlen($cityOrPincode) > 80) {
    $fieldErrors['cityOrPincode'] = 'Enter your city/locality in Lucknow or 6-digit PIN code.';
}

if (!in_array($propertyType, SOLAR_PROPERTY_TYPES, true)) {
    $fieldErrors['propertyType'] = 'Please select your property type.';
}

if (mb_strlen($monthlyBill) < 1 || mb_strlen($monthlyBill) > 40) {
    $fieldErrors['monthlyBill'] = 'Enter your average monthly electricity bill (in ₹).';
}

if (!in_array($serviceRequired, solar_get_allowed_services(), true)) {
    $fieldErrors['serviceRequired'] = 'Please select the solar service required.';
}

if (mb_strlen($message) > 1500) {
    $fieldErrors['message'] = 'Message must be under 1,500 characters.';
}

if (mb_strlen($sourcePage) > 120) {
    $sourcePage = '/';
}

if (!empty($fieldErrors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Please check the highlighted form fields and try again.',
        'fieldErrors' => $fieldErrors,
    ]);
    exit;
}

try {
    $saved = solar_insert_enquiry([
        'fullName' => $fullName,
        'mobileNumber' => $cleanMobile,
        'email' => $email,
        'cityOrPincode' => $cityOrPincode,
        'propertyType' => $propertyType,
        'monthlyBill' => $monthlyBill,
        'serviceRequired' => $serviceRequired,
        'message' => $message,
        'sourcePage' => $sourcePage ?: '/',
    ]);

    // Optional external CRM / notification webhook forwarding
    $webhookUrl = getenv('ENQUIRY_WEBHOOK_URL') ?: '';
    if ($webhookUrl !== '' && function_exists('curl_init')) {
        $ch = curl_init($webhookUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 2,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode([
                'referenceCode' => $saved['referenceCode'],
                'fullName' => $fullName,
                'mobileNumber' => $cleanMobile,
                'email' => $email,
                'cityOrPincode' => $cityOrPincode,
                'propertyType' => $propertyType,
                'monthlyBill' => $monthlyBill,
                'serviceRequired' => $serviceRequired,
                'message' => $message,
                'sourcePage' => $sourcePage,
                'createdAt' => $saved['createdAt'],
            ]),
        ]);
        @curl_exec($ch);
        @curl_close($ch);
    }

    http_response_code(201);
    echo json_encode([
        'success' => true,
        'referenceCode' => $saved['referenceCode'],
        'createdAt' => $saved['createdAt'],
        'message' => 'Your solar enquiry has been saved. Our Lucknow solar advisory desk will contact you during business hours.',
    ]);
} catch (Throwable $e) {
    error_log('SOLAR LUCKNOW DB Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Unable to save your enquiry to the server database right now. Please call or WhatsApp our Lucknow desk directly.',
    ]);
}
