<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? "Hotel Management System") ?></title>
    <link rel="stylesheet" href="<?= ROOT ?>/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="nav-inner">
            <a href="<?= ROOT ?>/" class="brand">
                <span class="brand-mark"></span>
                <span>Hotel MVC</span>
            </a>
            <nav class="nav-links">
                <a href="<?= ROOT ?>/" class="nav-link active">Home</a>
                <a href="<?= ROOT ?>/bookings" class="nav-link">Reservations</a>
                <a href="<?= ROOT ?>/bookings/create" class="nav-link">New Booking</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <div>
                <span class="eyebrow">Front Desk &amp; Reservations</span>
                <h1>Calm, organized room management for modern hospitality.</h1>
                <p>Track guest check-ins, room assignments, nightly rates, and reservation statuses from one clean PHP MVC workspace.</p>
                <div class="hero-actions">
                    <a href="<?= ROOT ?>/bookings" class="btn btn-primary">Open Reservations</a>
                    <a href="<?= ROOT ?>/bookings/create" class="btn btn-secondary">+ New Booking</a>
                </div>
            </div>

            <aside class="hero-panel">
                <h2>System Highlights</h2>
                <ul class="feature-list">
                    <li>
                        <span class="feature-dot"></span>
                        <span>Create, update, view, and remove room reservations with server-side validation.</span>
                    </li>
                    <li>
                        <span class="feature-dot"></span>
                        <span>Monitor Reserved, Checked-In, Checked-Out, and Cancelled stays at a glance.</span>
                    </li>
                    <li>
                        <span class="feature-dot"></span>
                        <span>Backed by PDO prepared statements and MySQL (`hotel_db`).</span>
                    </li>
                </ul>
            </aside>
        </section>
    </main>
</body>
</html>