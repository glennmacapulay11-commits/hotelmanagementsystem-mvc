<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-primary py-3 text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Room Reservations</h5>
                <div>
                    <a href="<?= ROOT ?>" class="btn btn-outline-light btn-sm me-1">Home</a>
                    <a href="<?= ROOT ?>/bookings/create" class="btn btn-light btn-sm">+ New Booking</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Check-In</th>
                                <th>Check-Out</th>
                                <th>Status</th>
                                <th>Rate / Night</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($bookings)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No room reservations yet.</td>
                                </tr>
                            <?php endif; ?>

                            <?php foreach ($bookings as $b): ?>
                                <?php
                                $badgeClass = match ($b["status"]) {
                                    "Checked-In" => "bg-success",
                                    "Reserved" => "bg-info text-dark",
                                    "Checked-Out" => "bg-secondary",
                                    "Cancelled" => "bg-danger",
                                    default => "bg-light text-dark",
                                };
                                ?>
                                <tr>
                                    <td><?= (int)$b["id"] ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= htmlspecialchars($b["guest_name"]) ?></div>
                                        <?php if (!empty($b["guest_email"])): ?>
                                            <small class="text-muted"><?= htmlspecialchars($b["guest_email"]) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($b["room_number"]) ?>
                                        <span class="badge bg-light text-dark border ms-1"><?= htmlspecialchars($b["room_type"]) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars(date("M d, Y", strtotime($b["check_in"]))) ?></td>
                                    <td><?= htmlspecialchars(date("M d, Y", strtotime($b["check_out"]))) ?></td>
                                    <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($b["status"]) ?></span></td>
                                    <td>₱<?= number_format((float)$b["nightly_rate"], 2) ?></td>
                                    <td class="text-end">
                                        <a href="<?= ROOT ?>/bookings/update/<?= (int)$b["id"] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form method="post" action="<?= ROOT ?>/bookings/delete/<?= (int)$b["id"] ?>" class="d-inline" onsubmit="return confirm('Delete this reservation?')">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>