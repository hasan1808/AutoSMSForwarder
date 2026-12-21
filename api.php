<?php
/**
 * نمونهٔ کامل فایل api.php برای دریافت پیامک از اپلیکیشن
 * پیام‌رسان خودکار / Auto SMS Forwarder (sms.mrjenabi.com)
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method Not Allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '', true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON']);
    exit;
}

$secret = (string)($data['secret'] ?? '');
if ($secret === '' || !hash_equals(SMS_SECRET_KEY, $secret)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
    exit;
}

$id     = trim((string)($data['id'] ?? ''));
$sender = trim((string)($data['sender'] ?? ''));
$body   = (string)($data['body'] ?? '');
$ts     = (int)($data['ts'] ?? 0);
$source = trim((string)($data['source'] ?? 'sms'));

if ($id === '' || $sender === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Missing id or sender']);
    exit;
}

// در حالت تست اتصال، فقط تایید دریافت برمی‌گردانیم (در فایل ذخیره نمی‌شود)
if ($source === 'test') {
    echo json_encode(['ok' => true, 'test' => true]);
    exit;
}

// ذخیره در فایل JSON با قفل هم‌زمانی و جلوگیری از ثبت تکراری
$fp = fopen(SMS_STORAGE_FILE, 'c+');
if ($fp === false) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Storage open failed']);
    exit;
}

flock($fp, LOCK_EX);
$contents = stream_get_contents($fp);
$list = json_decode($contents ?: '[]', true);
if (!is_array($list)) {
    $list = [];
}

$duplicate = false;
foreach ($list as $item) {
    if (($item['id'] ?? '') === $id) {
        $duplicate = true;
        break;
    }
}

if (!$duplicate) {
    array_unshift($list, [
        'id'          => $id,
        'sender'      => $sender,
        'body'        => $body,
        'ts'          => $ts,
        'source'      => $source,
        'received_at' => date('c'),
    ]);
    if (count($list) > SMS_MAX_STORED) {
        $list = array_slice($list, 0, SMS_MAX_STORED);
    }
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($list, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
}

flock($fp, LOCK_UN);
fclose($fp);

echo json_encode(['ok' => true, 'duplicate' => $duplicate]);
