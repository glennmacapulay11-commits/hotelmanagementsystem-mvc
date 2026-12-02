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
    <title><?= htmlspecialchars($title ?? "Edit Reservation") ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body class="bg-light">
    <main class="container py-5" style="max-width: 760px;">
        <div class="card border-0 shadow-lg">
            <h5 class="card-header bg-primary py-3 text-white"><?= htmlspecialchars($title ?? "Edit Reservation") ?></h5>
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" class="row g-3">
                    <div class="col-md-6">
                        <label for="guest_name" class="form-label">Guest Full Name</label>
                        <input type="text" class="form-control" id="guest_name" name="guest_name" maxlength="120" value="<?= $v("guest_name") ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label for="guest_email" class="form-label">Guest Email (Optional)</label>
                        <input type="email" class="form-control" id="guest_email" name="guest_email" maxlength="120" value="<?= $v("guest_email") ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="room_number" class="form-label">Room Number</label>
                        <input type="text" class="form-control" id="room_number" name="room_number" maxlength="20" placeholder="e.g. 101, 204" value="<?= $v("room_number") ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label for="room_type" class="form-label">Room Type</label>
                        <select class="form-select" id="room_type" name="room_type" required>
                            <option value="" disabled <?= $v("room_type") === "" ? "selected" : "" ?>>Choose...</option>
                            <?php foreach ($roomTypes as $type): ?>
                                <option value="<?= $type ?>" <?= $v("room_type") === $type ? "selected" : "" ?>><?= $type ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="check_in" class="form-label">Check-In Date</label>
                        <input type="date" class="form-control" id="check_in" name="check_in" value="<?= $v("check_in") ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label for="check_out" class="form-label">Check-Out Date</label>
                        <input type="date" class="form-control" id="check_out" name="check_out" value="<?= $v("check_out") ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">Booking Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <?php foreach ($statuses as $st): ?>
                                <option value="<?= $st ?>" <?= $v("status") === $st ? "selected" : "" ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="nightly_rate" class="form-label">Nightly Rate (₱)</label>
                        <input type="number" step="0.01" min="1" class="form-control" id="nightly_rate" name="nightly_rate" value="<?= $v("nightly_rate") ?>" required>
                    </div>

                    <div class="col-12 d-flex gap-2 justify-content-end mt-4">
                        <a href="<?= ROOT ?>/bookings" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Reservation</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>