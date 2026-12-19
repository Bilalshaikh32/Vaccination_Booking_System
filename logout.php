<?php
require __DIR__ . '/ui.php';
demo_session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Use the Sign out button in the workspace.');
}
if (!hash_equals(demo_token(), demo_input('demo_token'))) {
    http_response_code(400);
    exit('Please reload the workspace before signing out.');
}
$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => $params['path'],
    'domain' => $params['domain'],
    'secure' => $params['secure'],
    'httponly' => $params['httponly'],
    'samesite' => $params['samesite'],
]);
session_destroy();
header('Location: /login.php', true, 303);
exit;
