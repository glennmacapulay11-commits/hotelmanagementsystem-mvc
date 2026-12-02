<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? "Hotel Management System") ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="p-5 bg-white rounded shadow-sm border">
            <h1 class="h3 mb-3">Hotel Management System</h1>
            <p class="text-muted mb-4">Manage room reservations, check-in/check-out schedules, and nightly rates using PHP MVC and MySQL.</p>
            <a href="<?= ROOT ?>/bookings" class="btn btn-primary">Open Reservations</a>
            <a href="<?= ROOT ?>/bookings/create" class="btn btn-outline-primary ms-2">+ New Booking</a>
        </div>
    </main>
</body>
</html>