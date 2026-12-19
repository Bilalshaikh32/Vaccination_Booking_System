<?php
require __DIR__ . '/ui.php';
demo_session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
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
    header('Location: /login.php');
    exit;
}
$stmt = $conn->prepare('SELECT COUNT(*) FROM bookings WHERE user_id = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->bind_result($total);
$stmt->fetch();
$stmt->close();

$stmt = $conn->prepare('SELECT booking_date, booking_time, resource FROM bookings WHERE user_id = ? ORDER BY id DESC LIMIT 10');
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->bind_result($date, $time, $resource);
$requests = [];
while ($stmt->fetch()) {
    $requests[] = ['date' => $date, 'time' => $time, 'resource' => $resource];
}
$stmt->close();
$conn->close();
demo_header('Dashboard', 'dashboard');
?>
<main id="main" class="shell dashboard">
    <section class="hero dashboard-hero" aria-labelledby="dashboard-title">
        <div>
            <p class="eyebrow"><span></span> YOUR DEMO WORKSPACE</p>
            <h1 id="dashboard-title">Appointment dashboard</h1>
            <p class="hero-copy">Save a sample vaccination request and keep track of it in one place.</p>
            <a class="button hero-button" href="/book.php"><?= demo_icon('plus') ?> New appointment request</a>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <span class="orbit orbit-a"></span><span class="orbit orbit-b"></span>
            <div class="hero-stamp"><?= demo_icon('calendar') ?></div><span class="spark spark-a">+</span><span class="spark spark-b">+</span>
        </div>
    </section>
    <div class="dashboard-grid">
        <section class="panel requests" aria-labelledby="requests-title">
            <div class="requests-title">
                <div class="section-heading"><p class="label">REQUEST HISTORY</p><h2 id="requests-title">Your requests</h2><p>Up to 10 of the most recently saved requests.</p></div>
                <a class="button secondary" href="/book.php"><?= demo_icon('plus') ?> New request</a>
            </div>
            <?php if ($requests === []): ?>
                <div class="empty"><span class="tile-icon"><?= demo_icon('calendar') ?></span><h3>No requests yet</h3><p>Make a demo request to see how it appears here.</p></div>
            <?php else: ?>
                <ul class="request-list">
                <?php foreach ($requests as $request): ?>
                    <li>
                        <span class="tile-icon"><?= demo_icon('calendar') ?></span>
                        <div class="request-info">
                            <strong><?= demo_escape($request['resource']) ?></strong>
                            <time datetime="<?= demo_escape($request['date'] . 'T' . substr($request['time'], 0, 5)) ?>"><?= demo_escape((new DateTimeImmutable($request['date'] . 'T' . $request['time']))->format('M j, Y · g:i A')) ?></time>
                        </div>
                        <span class="status"><?= demo_icon('check') ?> Saved</span>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
        <div class="dashboard-side">
            <section class="panel snapshot" aria-labelledby="account-title">
                <span class="tile-icon"><?= demo_icon('clip') ?></span>
                <h2 id="account-title">At a glance</h2>
                <dl><div><dt>Demo account</dt><dd><?= demo_escape($username) ?></dd></div><div><dt>Saved requests</dt><dd><?= (int) $total ?></dd></div></dl>
            </section>
            <?php demo_notice(); ?>
        </div>
    </div>
</main>
<?php demo_footer(); ?>
