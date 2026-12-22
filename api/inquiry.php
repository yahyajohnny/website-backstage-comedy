<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method Not Allowed']);
    exit;
}

$raw = file_get_contents('php://input') ?: '';
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

if (!empty($data['website'])) {
    echo json_encode(['ok' => true, 'message' => 'Danke! Wir melden uns.']);
    exit;
}

$name = trim((string) ($data['name'] ?? ''));
$email = trim((string) ($data['email'] ?? ''));
$company = trim((string) ($data['company'] ?? ''));
$message = trim((string) ($data['message'] ?? ''));
$consent = !empty($data['consent']);

if ($name === '' || $company === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$consent) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Bitte alle Pflichtfelder ausfüllen.']);
    exit;
}

$to = 'haha@backstage-comedy.de';
$subject = 'Anfrage Backstage Comedy Night';
$body = "Name: {$name}\nFirma: {$company}\nE-Mail: {$email}\nNachricht:\n{$message}\n";
$headers = 'From: website@backstage-comedy.de' . "\r\n" . 'Reply-To: ' . $email;
$sent = @mail($to, $subject, $body, $headers);

if (!$sent) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Senden fehlgeschlagen. Bitte an haha@backstage-comedy.de schreiben.']);
    exit;
}

echo json_encode(['ok' => true, 'message' => 'Danke! Wir melden uns.']);
