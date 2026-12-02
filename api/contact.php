<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/csrf.php';
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'demo' => true,
        'message' => 'Method not allowed.',
    ]);
    exit;
}

// Verify stateless CSRF cookie + token
$submittedToken = (string) ($_POST['csrf_token'] ?? '');
if (!sheild_verify_csrf_token($submittedToken)) {
    http_response_code(403);
    echo json_encode([
        'ok' => false,
        'demo' => true,
        'message' => 'Security token verification failed. Please reload the page and try again.',
    ]);
    exit;
}

// Honeypot check
$honeypot = trim((string) ($_POST['website'] ?? ''));
if ($honeypot !== '') {
    http_response_code(400);
    echo json_encode([
        'ok' => false,
        'demo' => true,
        'message' => 'Invalid submission detected.',
    ]);
    exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$subject = trim((string) ($_POST['subject'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

$errors = [];

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    $errors['name'] = 'Please enter your name (2–100 characters).';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please provide a valid email address (e.g., you@example.com).';
}

if ($subject === '') {
    $errors['subject'] = 'Please select a subject topic.';
}

if (mb_strlen($message) < 10 || mb_strlen($message) > 1500) {
    $errors['message'] = 'Please enter a message between 10 and 1500 characters.';
}

if ($errors !== []) {
    http_response_code(422);
    echo json_encode([
        'ok' => false,
        'demo' => true,
        'errors' => $errors,
        'message' => 'Please review the highlighted fields before submitting.',
    ]);
    exit;
}

echo json_encode([
    'ok' => true,
    'demo' => true,
    'message' => 'Demonstration Complete: Your inputs passed validation, but no backend email server is configured so this message was NOT sent or stored. For urgent assistance, please call 112 or 181.',
]);
