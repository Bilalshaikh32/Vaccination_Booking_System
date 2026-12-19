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
    <section class="dashboard-title" aria-labelledby="dashboard-title">
        <div>
            <p class="eyebrow"><span>03</span> &nbsp; APPOINTMENT DESK</p>
            <h1 id="dashboard-title">Appointment dashboard</h1>
            <p>Save a sample vaccination request and keep track of it here.</p>
        </div>
        <a class="button primary" href="/book.php"><?= demo_icon('plus') ?> New appointment request</a>
    </section>
    <div class="dashboard-grid">
        <section class="requests" aria-labelledby="requests-title">
            <div class="requests-title">
                <div class="section-heading"><p class="label">REQUEST HISTORY</p><h2 id="requests-title">Your requests</h2><p>Up to 10 of the most recently saved requests.</p></div>
            </div>
            <?php if ($requests === []): ?>
                <div class="empty"><span class="tile-icon"><?= demo_icon('calendar') ?></span><h3>No requests yet</h3><p>Make a demo request to see how it appears here.</p></div>
            <?php else: ?>
                <ul class="request-list">
                <?php foreach ($requests as $request):
                    $requestDate = new DateTimeImmutable($request['date'] . 'T' . $request['time']);
                ?>
                    <li>
                        <span class="date-tile" aria-hidden="true"><span><?= demo_escape($requestDate->format('M')) ?></span><strong><?= demo_escape($requestDate->format('d')) ?></strong></span>
                        <div class="request-info">
                            <strong><?= demo_escape($request['resource']) ?></strong>
                            <time datetime="<?= demo_escape($requestDate->format('Y-m-d\\TH:i')) ?>"><?= demo_escape($requestDate->format('F j, Y · g:i A')) ?></time>
                        </div>
                        <span class="status"><?= demo_icon('check') ?> Saved</span>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
        <div class="dashboard-side">
            <section class="snapshot" aria-labelledby="account-title">
                <span class="tile-icon"><?= demo_icon('clip') ?></span>
                <h2 id="account-title">At a glance</h2>
                <dl><div><dt>Demo account</dt><dd><?= demo_escape($username) ?></dd></div><div><dt>Saved requests</dt><dd><?= (int) $total ?></dd></div></dl>
            </section>
            <?php demo_notice(); ?>
        </div>
    </div>
</main>
<?php demo_footer(); ?>
