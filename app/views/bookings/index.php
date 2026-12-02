<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? "Reservations") ?></title>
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
                <a href="<?= ROOT ?>/" class="nav-link">Home</a>
                <a href="<?= ROOT ?>/bookings" class="nav-link active">Reservations</a>
                <a href="<?= ROOT ?>/bookings/create" class="nav-link">New Booking</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="page-header">
            <div>
                <h1><?= htmlspecialchars($title ?? "Room Reservations") ?></h1>
                <p>Manage guest stays, room numbers, check-in schedules, and nightly rates.</p>
            </div>
            <a href="<?= ROOT ?>/bookings/create" class="btn btn-primary">+ New Booking</a>
        </div>

        <div class="card">
            <?php if (empty($bookings)): ?>
                <div class="empty-state">
                    <p>No room reservations yet.</p>
                    <a href="<?= ROOT ?>/bookings/create" class="btn btn-primary btn-sm">Create First Booking</a>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Type</th>
                                <th>Check-In</th>
                                <th>Check-Out</th>
                                <th>Rate</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $row): ?>
                                <?php
                                $statusSlug = strtolower(str_replace(" ", "-", (string)($row["status"] ?? "reserved")));
                                ?>
                                <tr>
                                    <td><?= (int)($row["id"] ?? 0) ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars((string)($row["guest_name"] ?? "")) ?></strong>
                                        <?php if (!empty($row["guest_email"])): ?>
                                            <div style="font-size:0.82rem;color:var(--text-muted);"><?= htmlspecialchars((string)$row["guest_email"]) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars((string)($row["room_number"] ?? "")) ?></td>
                                    <td><?= htmlspecialchars((string)($row["room_type"] ?? "")) ?></td>
                                    <td><?= htmlspecialchars((string)($row["check_in"] ?? "")) ?></td>
                                    <td><?= htmlspecialchars((string)($row["check_out"] ?? "")) ?></td>
                                    <td>₱<?= number_format((float)($row["nightly_rate"] ?? 0), 2) ?></td>
                                    <td>
                                        <span class="badge badge-<?= htmlspecialchars($statusSlug) ?>">
                                            <?= htmlspecialchars((string)($row["status"] ?? "Reserved")) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <a href="<?= ROOT ?>/bookings/update/<?= (int)($row["id"] ?? 0) ?>" class="btn btn-secondary btn-sm">Edit</a>
                                            <form method="post" action="<?= ROOT ?>/bookings/delete/<?= (int)($row["id"] ?? 0) ?>" onsubmit="return confirm('Delete this reservation?');">
                                                <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>