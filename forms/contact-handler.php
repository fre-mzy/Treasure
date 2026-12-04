<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

// Only accept form submissions.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.php');
    exit;
}

// Redirect helper.
function redirectWithStatus(string $status): never
{
    header('Location: ../contact.php?status=' . urlencode($status));
    exit;
}

// Honeypot spam protection.
$honeypot = trim($_POST['website'] ?? '');

if ($honeypot !== '') {
    // Silently reject automated spam.
    redirectWithStatus('success');
}

// Collect and validate fields.
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (
    $name === '' ||
    $email === '' ||
    $subject === '' ||
    $message === ''
) {
    redirectWithStatus('error');
}

if (
    mb_strlen($name) > 100 ||
    mb_strlen($email) > 150 ||
    mb_strlen($message) > 5000
) {
    redirectWithStatus('error');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectWithStatus('error');
}

// Only allow known enquiry categories.
$allowedSubjects = [
    'Website Development',
    'Data Analysis',
    'AI and Automation',
    'Software Development',
    'Collaboration',
    'Employment Opportunity',
    'Other'
];

if (!in_array($subject, $allowedSubjects, true)) {
    redirectWithStatus('error');
}

// Prevent newline/header injection.
$name = str_replace(["\r", "\n"], ' ', $name);
$email = str_replace(["\r", "\n"], '', $email);

// Prepare email.
$recipient = SITE_EMAIL;
$mailSubject = 'Portfolio Enquiry: ' . $subject;

$mailBody = "
You have received a new enquiry through your Fremzy Tech website.

NAME:
{$name}

EMAIL:
{$email}

ENQUIRY TYPE:
{$subject}

MESSAGE:
{$message}

--------------------------------
Sent through the Fremzy Tech contact form.
";

$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'From: Fremzy Tech Website <' . $recipient . '>',
    'Reply-To: ' . $email,
    'X-Mailer: PHP/' . phpversion()
];

// Send email.
$sent = mail(
    $recipient,
    $mailSubject,
    $mailBody,
    implode("\r\n", $headers)
);

if ($sent) {
    redirectWithStatus('success');
}

redirectWithStatus('error');
