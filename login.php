<?php
require __DIR__ . '/ui.php';
demo_session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: /ViewWeb.php');
    exit;
}
$error = '';
$username = '';
$registered = $_SESSION['registered'] ?? false;
unset($_SESSION['registered']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = demo_input('username');
    $password = demo_input('password', false);
    if (!hash_equals(demo_token(), demo_input('demo_token'))) {
        http_response_code(400);
        $error = 'This form expired. Reload the page and try again.';
    } elseif ($username === '' || strlen($username) > 80 || $password === '' || strlen($password) > 72) {
        $error = 'Username or password is incorrect.';
    } else {
        require __DIR__ . '/config.php';
        $stmt = $conn->prepare('SELECT id, password FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->bind_result($id, $hashedPassword);

        if ($stmt->fetch() && password_verify($password, $hashedPassword)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $id;
            unset($_SESSION['demo_token']);
            header('Location: ViewWeb.php', true, 303);
            exit;
        }

        $error = 'Username or password is incorrect.';
        $stmt->close();
        $conn->close();
    }
}
?>
<?php demo_header('Sign in', 'login'); ?>
<main id="main" class="shell auth-layout">
    <section class="hero auth-hero">
        <p class="eyebrow"><span></span> THE BOOKING WORKSPACE</p>
        <h1>Back to your requests.</h1>
        <p class="hero-copy">Sign in to see the demo appointments you requested and save a new one.</p>
        <div class="hero-aside"><?= demo_icon('clip') ?><div><strong>Your saved requests stay together</strong><small>Only requests tied to your demo account appear in your dashboard.</small></div></div>
    </section>
    <section class="panel auth-panel" aria-labelledby="login-title">
        <p class="label">WELCOME BACK</p>
        <h2 id="login-title">Sign in</h2>
        <p class="muted">New to the workspace? <a href="/register.php">Create an account</a></p>
        <?php if ($registered): ?><p class="form-message success" role="status">Demo account created. You can now sign in.</p><?php endif; ?>
        <?php if ($error !== ''): ?><p class="form-message error" role="alert"><?= demo_escape($error) ?></p><?php endif; ?>
        <form class="stack" method="post" action="/login.php">
            <input type="hidden" name="demo_token" value="<?= demo_escape(demo_token()) ?>">
            <label>Username<input name="username" autocomplete="username" required maxlength="80" value="<?= demo_escape($username) ?>"></label>
            <label>Password<input type="password" name="password" autocomplete="current-password" required maxlength="72"></label>
            <button class="button primary" type="submit">Sign in <?= demo_icon('arrow') ?></button>
        </form>
        <?php demo_notice(); ?>
    </section>
</main>
<?php demo_footer(); ?>
