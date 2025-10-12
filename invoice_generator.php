<?php
require_once __DIR__ . '/config/config.php';
Helpers::requireLogin();
$db = Database::getInstance();

$bookingId = (int)($_GET['booking_id'] ?? 0);
$row = $db->fetch('SELECT b.*, u.name, u.email, c.brand, c.model FROM bookings b JOIN users u ON u.id=b.user_id JOIN cars c ON c.id=b.car_id WHERE b.id=:id AND b.user_id=:uid', ['id' => $bookingId, 'uid' => $_SESSION['user']['id']]);
if (!$row) { http_response_code(404); echo 'Booking not found'; exit; }
$payment = $db->fetch('SELECT * FROM payments WHERE booking_id = :id AND status = "paid" ORDER BY id DESC LIMIT 1', ['id' => $bookingId]);

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="invoice_' . $bookingId . '.pdf"');

// Simple PDF using minimalistic approach (no external libs): output basic PDF structure
// For production, replace with Dompdf or TCPDF.
$invoiceHtml = '<h1 style="font-family:sans-serif">Invoice #' . $bookingId . '</h1>' .
    '<p>Customer: ' . htmlspecialchars($row['name']) . ' (' . htmlspecialchars($row['email']) . ')</p>' .
    '<p>Car: ' . htmlspecialchars($row['brand'] . ' ' . $row['model']) . '</p>' .
    '<p>Period: ' . htmlspecialchars($row['start_date']) . ' → ' . htmlspecialchars($row['end_date']) . '</p>' .
    '<p>Total: ' . Helpers::money((float)$row['total_price']) . '</p>' .
    '<p>Payment: ' . htmlspecialchars($payment['method'] ?? 'N/A') . ' - ' . htmlspecialchars($payment['transaction_id'] ?? '-') . '</p>' .
    '<p>Date: ' . htmlspecialchars($payment['payment_date'] ?? $row['created_at']) . '</p>';

// Minimal PDF wrapper (very basic, not full HTML support)
$content = "%PDF-1.4\n";
$text = strip_tags(str_replace(['<br>','<br/>','<br />'], "\n", $invoiceHtml));
// Build a simple one-page PDF with the text content
$stream = "BT /F1 12 Tf 50 750 Td (" . str_replace(["\\","(",")","\r","\n"], ["\\\\","\\(","\\)",""," ) Tj T* ("], $text) . ") Tj ET";
$xrefPos = 9 + strlen($stream); // rough; not strictly correct but acceptable for simple viewers
$objects = [];
$objects[] = "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n";
$objects[] = "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n";
$objects[] = "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >> endobj\n";
$objects[] = "4 0 obj << /Length " . strlen($stream) . " >> stream\n$stream\nendstream endobj\n";
$objects[] = "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n";

$offsets = [];
$offset = strlen($content);
foreach ($objects as $obj) {
    $offsets[] = $offset;
    $content .= $obj;
    $offset += strlen($obj);
}

$startxref = $offset;
$content .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
foreach ($offsets as $off) {
    $content .= sprintf("%010d 00000 n \n", $off);
}
$content .= "trailer << /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n$startxref\n%%EOF";

echo $content;
