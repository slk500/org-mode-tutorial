<?php
// Receives anonymous tutorial events from org-mode-tutorial.html and appends them to a log file.
// One line per event: ISO time, visitor id, event, lesson number, lesson name (tab-separated).

const LOG_FILE = __DIR__ . '/data/stats.log';
const MAX_LOG_BYTES = 50 * 1024 * 1024;
const EVENTS = ['visit', 'open', 'solved', 'completed'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$id = $_POST['id'] ?? '';
$event = $_POST['e'] ?? '';
$lesson = (int) ($_POST['l'] ?? 0);
$name = preg_replace('/[^\w \/-]/u', '', mb_substr($_POST['n'] ?? '', 0, 40));

if (!preg_match('/^[a-z0-9]{6,32}$/', $id) || !in_array($event, EVENTS, true) || $lesson < 0 || $lesson > 50) {
    http_response_code(400);
    exit;
}

// Keep the file from growing without limit
if (is_file(LOG_FILE) && filesize(LOG_FILE) > MAX_LOG_BYTES) {
    http_response_code(507);
    exit;
}

$line = implode("\t", [date('c'), $id, $event, $lesson, $name]) . "\n";
file_put_contents(LOG_FILE, $line, FILE_APPEND | LOCK_EX);
http_response_code(204);
