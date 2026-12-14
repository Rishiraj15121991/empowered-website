<?php
// EmpowerEd inquiry form handler for Namecheap shared hosting.
// Emails each valid inquiry to info@empoweredcommunityinitiative.com.

date_default_timezone_set('America/Toronto');

const TO_ADDRESS   = 'info@empoweredcommunityinitiative.com';
const FROM_ADDRESS = 'info@empoweredcommunityinitiative.com';
const FROM_NAME    = 'EmpowerEd Website';

$wantsJson = isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;

function finish(bool $ok, string $message, bool $wantsJson): void
{
    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($ok ? 200 : 400);
        echo json_encode(['ok' => $ok, 'message' => $message]);
    } else {
        header('Location: contact.html?' . ($ok ? 'sent=1' : 'error=1'), true, 303);
    }
    exit;
}

function field(string $key, int $max = 200): string
{
    $value = isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
    $value = str_replace(["\r", "\0"], '', $value);
    return mb_substr($value, 0, $max);
}

function oneLine(string $value): string
{
    return trim(preg_replace('/[\r\n\t]+/', ' ', $value));
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    finish(false, 'Please use the form on our contact page.', $wantsJson);
}

// Spam checks: a hidden field people never see, and a minimum fill time.
if (field('website') !== '') {
    finish(true, 'Thank you.', $wantsJson); // quietly ignore bots
}
$startedAt = (int) field('ts', 20);
if ($startedAt > 0 && (time() - (int) ($startedAt / 1000)) < 3) {
    finish(true, 'Thank you.', $wantsJson);
}

$name   = oneLine(field('parent_name', 120));
$email  = oneLine(field('email', 200));
$phone  = oneLine(field('phone', 40));
$reach  = oneLine(field('reach', 20));
$role   = oneLine(field('role', 60));
$age    = oneLine(field('age', 20));
$about  = field('about', 3000);
$access = oneLine(field('accommodations', 500));
$consent = field('consent', 10);

$allowedReach = ['Email', 'Phone', 'Text message'];
$allowedRoles = ['Parent or legal guardian', 'Youth or student', 'School, daycare, or community facility', 'ECEA or community educator', 'Volunteer', 'Other'];
$allowedAges = ['', '4–6', '7–9', '10–12', '13–15', '16–18', 'Mixed ages'];
$allowedPrograms = ['Protective Life Skills Curriculum', 'ECEA-Led Social-Emotional Learning', 'Youth Empowerment & Emotional Expression', 'Caregiver & Educator Resource Sessions', 'Host a free workshop', 'Not sure yet'];

$programs = [];
if (isset($_POST['program']) && is_array($_POST['program'])) {
    foreach ($_POST['program'] as $p) {
        if (is_string($p) && in_array($p, $allowedPrograms, true)) {
            $programs[] = $p;
        }
    }
}

$missing = [];
if ($name === '') { $missing[] = 'your name'; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $missing[] = 'a valid email'; }
if (!in_array($reach, $allowedReach, true)) { $missing[] = 'the best way to reach you'; }
if (!in_array($role, $allowedRoles, true)) { $missing[] = 'who you are'; }
if (!in_array($age, $allowedAges, true)) { $age = ''; }
if ($consent === '') { $missing[] = 'your consent'; }
if ($missing) {
    finish(false, 'Please add ' . implode(', ', $missing) . '.', $wantsJson);
}

$subject = 'New website inquiry from ' . $name;
$body = "A new inquiry came in through the EmpowerEd website.\n\n"
    . "Name: $name\n"
    . "Email: $email\n"
    . 'Phone: ' . ($phone !== '' ? $phone : '(not given)') . "\n"
    . "Best way to reach: $reach\n"
    . "I am a: $role\n"
    . 'Age range: ' . ($age !== '' ? $age : '(not given)') . "\n"
    . 'Programs of interest: ' . ($programs ? implode(', ', $programs) : '(none selected)') . "\n"
    . 'Accommodations to communicate: ' . ($access !== '' ? $access : '(none)') . "\n\n"
    . "Message:\n" . ($about !== '' ? $about : '(nothing added)') . "\n\n"
    . "Consent to be contacted: yes\n"
    . 'Sent: ' . date('Y-m-d H:i T') . "\n\n"
    . "Reply to this email to answer them directly.\n";

$encodedSubject = function_exists('mb_encode_mimeheader') ? mb_encode_mimeheader($subject, 'UTF-8') : $subject;
$headers = [
    'From: ' . FROM_NAME . ' <' . FROM_ADDRESS . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'X-Mailer: EmpowerEd website',
];

$sent = mail(TO_ADDRESS, $encodedSubject, $body, implode("\r\n", $headers), '-f' . FROM_ADDRESS);

if (!$sent) {
    finish(false, 'Sorry, your message could not be sent. Please email info@empoweredcommunityinitiative.com or call 647-946-9541.', $wantsJson);
}
finish(true, 'Thank you.', $wantsJson);
