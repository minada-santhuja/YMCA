<?php
require __DIR__ . '/lib/core.php';
header('Content-Type: application/json; charset=utf-8');

function reply(int $code, bool $ok, string $msg = ''): void {
    http_response_code($code);
    echo json_encode(['ok' => $ok, 'message' => $msg]);
    exit;
}
function field(string $k, int $max): string {
    $v = $_POST[$k] ?? '';
    if (!is_string($v)) return '';
    $v = trim(str_replace("\0", '', $v));
    return function_exists('mb_substr') ? mb_substr($v, 0, $max) : substr($v, 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(405, false, 'Method not allowed');
if (field('website', 100) !== '') reply(200, true);              // honeypot: bots fill this
$type = field('type', 20);
if (!in_array($type, ['contact', 'membership', 'rsvp'], true)) reply(400, false, 'Invalid request');
$row = ['id' => bin2hex(random_bytes(8)), 'type' => $type, 'date' => date('Y-m-d H:i'),
        'name' => field('name', 100), 'phone' => field('phone', 30)];
if ($row['name'] === '' || !preg_match('/^[0-9+()\-\s]{7,30}$/', $row['phone']))
    reply(422, false, 'Please enter your name and a valid phone number.');
if ($type === 'rsvp') {
    $row += ['event' => field('event', 200)];
} else {
    // contact + legacy membership
    $email = field('email', 120);
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        reply(422, false, 'Please enter a valid email address.');
    }
    $message = field('message', 1500);
    if ($type === 'contact' && $message === '') {
        reply(422, false, 'Please write your message.');
    }
    $row += [
        'email' => $email,
        'village' => field('village', 100),
        'interest' => field('interest', 100),
        'message' => $message,
    ];
}
if (!rate_ok('form', 8, 600)) reply(429, false, 'Too many submissions. Please try again in a few minutes.');
$saved = with_lock(function () use ($row) {
    $all = store_read('inbox');
    if (count($all) >= 5000) return false;
    array_unshift($all, $row);
    store_write('inbox', $all);
    return true;
});
$saved ? reply(200, true) : reply(503, false, 'We cannot accept forms right now. Please contact us directly.');
