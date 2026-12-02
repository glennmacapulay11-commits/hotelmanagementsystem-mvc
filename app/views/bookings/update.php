<?php
$b = $booking ?? [];
$v = fn(string $key): string => htmlspecialchars((string)($b[$key] ?? ""));
$roomTypes = ["Standard", "Deluxe", "Suite", "Family"];
$statuses = ["Reserved", "Checked-In", "Checked-Out", "Cancelled"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? "Edit Room Reservation") ?></title>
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

    <main class="container form-container">
        <div class="card">
            <div class="card-header-bar">
                <h1><?= htmlspecialchars($title ?? "Edit Room Reservation") ?></h1>
                <p>Update guest information, room details, stay dates, or reservation status.</p>
            </div>

            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert-danger">
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" class="form-grid">
                    <div class="form-group">
                        <label for="guest_name" class="form-label">Guest Full Name</label>
                        <input type="text" class="form-control" id="guest_name" name="guest_name" maxlength="120" value="<?= $v("guest_name") ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="guest_email" class="form-label">Guest Email (Optional)</label>
                        <input type="email" class="form-control" id="guest_email" name="guest_email" maxlength="120" value="<?= $v("guest_email") ?>">
                    </div>

                    <div class="form-group">
                        <label for="room_number" class="form-label">Room Number</label>
                        <input type="text" class="form-control" id="room_number" name="room_number" maxlength="20" placeholder="e.g. 101, 204" value="<?= $v("room_number") ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="room_type" class="form-label">Room Type</label>
                        <select class="form-select" id="room_type" name="room_type" required>
                            <option value="" disabled <?= $v("room_type") === "" ? "selected" : "" ?>>Choose...</option>
                            <?php foreach ($roomTypes as $type): ?>
                                <option value="<?= $type ?>" <?= $v("room_type") === $type ? "selected" : "" ?>><?= $type ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="check_in" class="form-label">Check-In Date</label>
                        <input type="date" class="form-control" id="check_in" name="check_in" value="<?= $v("check_in") ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="check_out" class="form-label">Check-Out Date</label>
                        <input type="date" class="form-control" id="check_out" name="check_out" value="<?= $v("check_out") ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">Booking Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <?php foreach ($statuses as $st): ?>
                                <option value="<?= $st ?>" <?= $v("status") === $st ? "selected" : "" ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nightly_rate" class="form-label">Nightly Rate (₱)</label>
                        <input type="number" step="0.01" min="1" class="form-control" id="nightly_rate" name="nightly_rate" value="<?= $v("nightly_rate") ?>" required>
                    </div>

                    <div class="form-actions">
                        <a href="<?= ROOT ?>/bookings" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Reservation</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>