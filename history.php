<?php
include("../config/auth.php");
include("../config/database.php");

checkUser();

$user = $_SESSION['user'];

$result = $conn->query("
SELECT bookings.*, trains.train_name, trains.origin, trains.destination
FROM bookings
JOIN trains ON bookings.train_id = trains.id
WHERE bookings.user_id = {$user['id']}
ORDER BY bookings.id DESC
");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking History</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

<nav class="bg-blue-900 text-white p-4 flex justify-between">
    <h1 class="font-bold text-xl">My Tickets</h1>
    <a href="dashboard.php">Dashboard</a>
</nav>

<div class="max-w-6xl mx-auto mt-10">

    <div class="bg-white shadow-xl rounded-2xl overflow-hidden">

        <table class="w-full">
            <thead class="bg-blue-900 text-white">
                <tr>
                    <th class="p-4">Booking ID</th>
                    <th class="p-4">Train</th>
                    <th class="p-4">Route</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Action</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="border-b">

                        <td class="p-4">#<?= $row['id'] ?></td>
                        <td class="p-4"><?= $row['train_name'] ?></td>
                        <td class="p-4">
                            <?= $row['origin'] ?> → <?= $row['destination'] ?>
                        </td>

                        <td class="p-4">
                            <?php if($row['status']=="Success"): ?>
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded">
                                    Success
                                </span>
                            <?php elseif($row['status']=="Pending"): ?>
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded">
                                    Pending
                                </span>
                            <?php else: ?>
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded">
                                    Cancelled
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="p-4">
                            <a href="ticket.php?id=<?= $row['id'] ?>"
                               class="bg-blue-900 text-white px-4 py-2 rounded">
                               View
                            </a>
                        </td>

                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>