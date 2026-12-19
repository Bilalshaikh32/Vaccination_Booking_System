<?php
require __DIR__ . '/ui.php';
demo_session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/config.php';
$userId = (int) $_SESSION['user_id'];
$stmt = $conn->prepare('SELECT username FROM users WHERE id = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->bind_result($username);
$accountExists = $stmt->fetch();
$stmt->close();
if (!$accountExists) {
    unset($_SESSION['user_id']);
    header('Location: login.php');
    exit;
}

$_SESSION['booking_token'] ??= bin2hex(random_bytes(32));
$success = $_SESSION['booking_success'] ?? false;
unset($_SESSION['booking_success']);
$error = '';
$first = $last = $phone = $date = $time = $resource = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $field = static fn(string $key): string =>
        is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    $first = $field('first_name');
    $last = $field('last_name');
    $phone = $field('phone_no');
    $date = $field('booking_date');
    $time = $field('booking_time');
    $resource = $field('resource');
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if (!hash_equals($_SESSION['booking_token'], $field('booking_token'))) {
        http_response_code(400);
        $error = 'Please reload the form before booking.';
    } elseif ($first === '' || strlen($first) > 100 || $last === '' || strlen($last) > 100 ||
        !preg_match('/^[+()0-9 .-]{3,32}$/D', $phone) || !preg_match('/[0-9]/', $phone) ||
        !$parsed || $parsed->format('Y-m-d') !== $date ||
        !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D', $time) ||
        $resource === '' || strlen($resource) > 120) {
        $error = 'Enter a first and last name, phone number, valid date and time, and demo location.';
    } else {
        $stmt = $conn->prepare('INSERT INTO bookings (user_id, first_name, last_name, phone_no, booking_date, booking_time, resource) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('issssss', $userId, $first, $last, $phone, $date, $time, $resource);
        $stmt->execute();
        $stmt->close();
        $_SESSION['booking_success'] = true;
        unset($_SESSION['booking_token']);
        header('Location: book.php', true, 303);
        exit;
    }
}
?>
<?php demo_header('New request', 'book'); ?>
<main id="main" class="shell book-layout">
    <a class="back-link" href="/ViewWeb.php">← Back to dashboard</a>
    <div class="section-heading"><p class="label">REQUEST WORKSPACE</p><h1>New appointment request</h1><p>Enter fictional contact information and a preferred date and time.</p></div>
    <div class="booking-grid">
        <section class="booking-panel" aria-labelledby="details-title">
            <?php if ($success): ?>
                <div class="confirmation" role="status">
                    <span class="tile-icon"><?= demo_icon('check') ?></span>
                    <h2 id="details-title">Demo request saved</h2>
                    <p>Your request is now listed on your dashboard. No real appointment was booked.</p>
                    <a class="button primary" href="/ViewWeb.php">View my requests <?= demo_icon('arrow') ?></a>
                    <a class="back-link" href="/book.php">Start another request</a>
                </div>
            <?php else: ?>
                <h2 id="details-title">Request details</h2>
                <?php if ($error !== ''): ?><p class="form-message error" role="alert"><?= demo_escape($error) ?></p><?php endif; ?>
                <form class="stack" method="post" action="/book.php">
                    <input type="hidden" name="booking_token" value="<?= demo_escape($_SESSION['booking_token']) ?>">
                    <fieldset class="booking-fields">
                        <legend><span>01</span> Contact details</legend>
                        <div class="field-grid">
                            <label>First name<input name="first_name" maxlength="100" required value="<?= demo_escape($first) ?>" placeholder="Casey"></label>
                            <label>Last name<input name="last_name" maxlength="100" required value="<?= demo_escape($last) ?>" placeholder="Sample"></label>
                        </div>
                        <label>Contact number<input type="tel" name="phone_no" maxlength="32" required value="<?= demo_escape($phone) ?>" placeholder="202-555-0100"></label>
                    </fieldset>
                    <fieldset class="booking-fields">
                        <legend><span>02</span> Appointment preferences</legend>
                        <div class="field-grid">
                            <label>Preferred date<input type="date" name="booking_date" required value="<?= demo_escape($date) ?>"></label>
                            <label>Preferred time<input type="time" name="booking_time" required value="<?= demo_escape($time) ?>"></label>
                        </div>
                        <label>Demo location<input name="resource" required maxlength="120" value="<?= demo_escape($resource) ?>" placeholder="e.g. Demo Clinic A"></label>
                    </fieldset>
                    <button class="button primary" type="submit">Save demo request <?= demo_icon('arrow') ?></button>
                </form>
            <?php endif; ?>
        </section>
        <aside class="stack book-help">
            <div class="helper-card">
                <p class="label">THE REQUEST JOURNEY</p>
                <h2>What happens next?</h2>
                <ol class="auth-steps">
                    <li><strong>Enter fictional details</strong><small>Add a contact and preferred slot.</small></li>
                    <li><strong>Save your request</strong><small>Look for the on-screen confirmation.</small></li>
                    <li><strong>Open the dashboard</strong><small>Your request appears in the history.</small></li>
                </ol>
                <p>A request does not hold a time slot or contact a clinic.</p>
            </div>
            <?php demo_notice(); ?>
        </aside>
    </div>
</main>
<?php demo_footer(); ?>
