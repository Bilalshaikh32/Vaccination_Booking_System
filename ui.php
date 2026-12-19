<?php

function demo_session_start(): void
{
    session_start([
        'use_strict_mode' => 1,
        'cookie_httponly' => true,
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'cookie_samesite' => 'Lax',
        'cache_limiter' => 'nocache',
    ]);
}

function demo_token(): string
{
    return $_SESSION['demo_token'] ??= bin2hex(random_bytes(32));
}

function demo_input(string $field, bool $trim = true): string
{
    $value = $_POST[$field] ?? '';
    return is_string($value) ? ($trim ? trim($value) : $value) : '';
}

function demo_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function demo_icon(string $name): string
{
    $paths = [
        'appointment' => '<path d="M5 7.5H19A1.5 1.5 0 0 1 20.5 9v10A1.5 1.5 0 0 1 19 20.5H5A1.5 1.5 0 0 1 3.5 19V9A1.5 1.5 0 0 1 5 7.5ZM8 4v7m8-7v7M10 15.5h4m-2-2v4"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18m-13 5h2m4 0h2"/>',
        'arrow' => '<path d="M4 12h15m-6-6 6 6-6 6"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/>',
        'clip' => '<path d="M8 5H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="8" y="3" width="8" height="4" rx="1"/><path d="M8 12h8m-8 4h5"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'moon' => '<path d="M13.6 3.4A8.8 8.8 0 1 0 20.6 14 7.2 7.2 0 0 1 13.6 3.4Z"/>',
        'sun' => '<circle cx="12" cy="12" r="3.5"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.4 1.4m11.2 11.2L19 19m0-14-1.4 1.4M6.4 17.6 5 19"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'check' => '<path d="m5 12 4 4 10-10"/>',
    ];
    return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

function demo_header(string $title, string $current): void
{
    $signedIn = isset($_SESSION['user_id']);
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= demo_escape($title) ?> | Vaccination Booking</title>
    <link rel="icon" type="image/svg+xml" href="/assets/appointment-mark.svg">
    <script src="/assets/workspace-theme.js"></script>
    <link rel="stylesheet" href="/assets/workspace.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="topbar">
    <div class="shell navbar">
        <a class="brand" href="<?= $signedIn ? '/ViewWeb.php' : '/register.php' ?>">
            <span class="brand-icon"><?= demo_icon('appointment') ?></span>
            <span><strong>Vaccination Booking</strong><small>Academic appointment desk</small></span>
        </a>
        <div class="nav-controls">
            <nav class="menu" aria-label="Main navigation">
                <?php if ($signedIn): ?>
                    <a href="/ViewWeb.php"<?= $current === 'dashboard' ? ' aria-current="page"' : '' ?>>Dashboard</a>
                    <a href="/book.php"<?= $current === 'book' ? ' aria-current="page"' : '' ?>>New request</a>
                    <form method="post" action="/logout.php"><input type="hidden" name="demo_token" value="<?= demo_escape(demo_token()) ?>"><button type="submit">Sign out</button></form>
                <?php elseif ($current === 'register'): ?>
                    <a class="menu-cta" href="/login.php">Sign in <?= demo_icon('arrow') ?></a>
                <?php else: ?>
                    <a class="menu-cta" href="/register.php">Create account <?= demo_icon('arrow') ?></a>
                <?php endif; ?>
            </nav>
            <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false" hidden>
                <span data-theme-icon="dark" aria-hidden="true"><?= demo_icon('moon') ?></span>
                <span data-theme-icon="light" aria-hidden="true"><?= demo_icon('sun') ?></span>
                Dark mode
            </button>
        </div>
    </div>
</header>
<?php
}

function demo_notice(): void
{
    ?>
    <aside class="notice"><?= demo_icon('info') ?><p><strong>Demo only.</strong> Use fictional information. A saved request does not reserve a real appointment or vaccine.</p></aside>
    <?php
}

function demo_footer(): void
{
    ?>
<footer class="site-footer"><div class="shell footer-inner"><span>Vaccination Booking <span class="dot">/</span> Academic project</span><span>No clinic connection <span class="dot">/</span> Fictional data only</span></div></footer>
</body>
</html>
<?php
}
