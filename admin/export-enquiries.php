<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

solar_require_admin();

$status = $_GET['status'] ?? null;
$search = $_GET['q'] ?? null;
$property = $_GET['property'] ?? null;
$service = $_GET['service'] ?? null;
$rows = solar_list_enquiries(1000, $status, $search, $property, $service);

$filename = 'solar-lucknow-enquiries-' . gmdate('Y-m-d') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");

$csvSafe = static function (?string $val): string {
    $v = (string) $val;
    if ($v !== '' && in_array($v[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
        return "'" . $v;
    }
    return $v;
};

fputcsv($out, [
    'Reference Code',
    'Full Name',
    'Mobile Number',
    'Email',
    'City / PIN Code',
    'Property Type',
    'Monthly Bill',
    'Service Required',
    'Message',
    'Status',
    'Admin Notes',
    'Source Page',
    'Created At (UTC)',
]);

foreach ($rows as $r) {
    fputcsv($out, [
        $csvSafe($r['referenceCode']),
        $csvSafe($r['fullName']),
        $csvSafe($r['mobileNumber']),
        $csvSafe($r['email']),
        $csvSafe($r['cityOrPincode']),
        $csvSafe($r['propertyType']),
        $csvSafe($r['monthlyBill']),
        $csvSafe($r['serviceRequired']),
        $csvSafe($r['message']),
        $csvSafe($r['status']),
        $csvSafe($r['adminNotes'] ?? ''),
        $csvSafe($r['sourcePage']),
        $csvSafe($r['createdAt']),
    ]);
}

fclose($out);
exit;
