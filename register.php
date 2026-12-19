<?php
require __DIR__ . '/ui.php';
demo_session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: /ViewWeb.php');
    exit;
}
$error = '';
$username = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = demo_input('username');
    $email = demo_input('email');
    $password = demo_input('password', false);

    if (!hash_equals(demo_token(), demo_input('demo_token'))) {
        http_response_code(400);
        $error = 'This form expired. Reload the page and try again.';
    } elseif ($username === '' || strlen($username) > 80 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 ||
        strlen($password) < 8 || strlen($password) > 72) {
        $error = 'Use a valid email, a username up to 80 bytes, and a password of 8 to 72 bytes.';
    } else {
        require __DIR__ . '/config.php';
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $username, $email, $hashedPassword);
        try {
            $stmt->execute();
            $_SESSION['registered'] = true;
            header('Location: login.php', true, 303);
            exit;
        } catch (mysqli_sql_exception $e) {
            if ((int) $e->getCode() !== 1062) {
                throw $e;
            }
            $error = 'That username or email is already registered.';
        }
        $stmt->close();
        $conn->close();
    }
}
?>
<?php demo_header('Create an account', 'register'); ?>
<main id="main" class="shell auth-layout register-layout">
    <div class="auth-intro">
        <p class="eyebrow"><span>01</span> &nbsp; APPOINTMENT DESK</p>
        <h1>Plan a sample<br class="desktop-break"> appointment.</h1>
        <p class="hero-copy">Practice choosing a date, time and location. Use fictional details and track the requests you save.</p>
    </div>
    <section class="panel auth-panel" aria-labelledby="register-title">
        <p class="label">GET STARTED</p>
        <h2 id="register-title">Create a demo account</h2>
        <p class="muted">Already registered? <a href="/login.php">Sign in</a></p>
        <?php if ($error !== ''): ?><p class="form-message error" role="alert"><?= demo_escape($error) ?></p><?php endif; ?>
        <form class="stack" method="post" action="/register.php">
            <input type="hidden" name="demo_token" value="<?= demo_escape(demo_token()) ?>">
            <label>Username<input name="username" autocomplete="username" maxlength="80" required value="<?= demo_escape($username) ?>" placeholder="e.g. sample-user"></label>
            <label>Email address<input type="email" name="email" autocomplete="email" maxlength="254" required value="<?= demo_escape($email) ?>" placeholder="you@example.test"></label>
            <label>Password<input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required aria-describedby="password-hint"><small id="password-hint" class="hint">Use at least 8 characters; choose a password only for this demo.</small></label>
            <button class="button primary" type="submit">Create account <?= demo_icon('arrow') ?></button>
        </form>
        <?php demo_notice(); ?>
    </section>
    <figure class="editorial-photo">
        <img src="/assets/booking-desk.webp" width="1000" height="666" fetchpriority="high" alt="A hand writing on paper at a wooden table">
        <figcaption><span>Illustrative photograph</span><a rel="noopener noreferrer" href="https://www.pexels.com/photo/person-writing-on-white-paper-4865537/">cottonbro studio / Pexels</a></figcaption>
    </figure>
    <ol class="auth-steps" aria-label="Demo journey">
        <li><strong>Create an account</strong><small>Use a fictional username and email.</small></li>
        <li><strong>Save a sample request</strong><small>Choose a practice date, time and location.</small></li>
        <li><strong>Check your dashboard</strong><small>See only the requests you saved.</small></li>
    </ol>
</main>
<?php demo_footer(); ?>
