<?php
// Route only the student demo and its local static assets.
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($path === '/') {
    header('Location: /register.php', true, 302);
    return true;
}
$pages = ['/register.php', '/login.php', '/ViewWeb.php', '/book.php', '/logout.php'];
if (in_array($path, $pages, true) || in_array($path, ['/assets/workspace.css', '/assets/workspace-theme.js', '/assets/booking-desk.webp', '/assets/appointment-mark.svg'], true) ||
    (is_string($path) && preg_match('~^/images/[a-zA-Z0-9._-]+\.(?:png|jpe?g|webp|gif|svg)$~iD', $path))) {
    return false;
}
http_response_code(404);
echo 'Not found.';
return true;
