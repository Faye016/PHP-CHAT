<?php
// GET  api.php?after=ID  -> messages newer than ID
// POST api.php (name, message) -> save a message
require __DIR__ . '/db.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');

function respond($data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Blocks forms on other websites from posting here
        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'fetch') respond(['error' => 'Forbidden'], 403);

        $name = $_POST['name'] ?? '';
        $text = $_POST['message'] ?? '';
        if (!is_string($name) || !is_string($text) || trim($name) === '' || trim($text) === '') {
            respond(['error' => 'Enter your name and a message.'], 422);
        }

        // Prepared statement prevents SQL injection
        $stmt = db()->prepare('INSERT INTO messages (name, text) VALUES (?, ?)');
        $stmt->execute([mb_substr(trim($name), 0, 30), mb_substr(trim($text), 0, 500)]);
        respond(['ok' => true], 201);
    }

    // Newest 100 after the given id, returned oldest first
    $stmt = db()->prepare(
        'SELECT id, name, text, UNIX_TIMESTAMP(created_at) AS time
         FROM messages WHERE id > ? ORDER BY id DESC LIMIT 100'
    );
    $stmt->execute([(int)($_GET['after'] ?? 0)]);
    respond(array_reverse($stmt->fetchAll()));
} catch (PDOException $e) {
    error_log($e->getMessage());
    respond(['error' => 'Database error. Check db.php and that MySQL is running.'], 500);
}
