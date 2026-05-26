<?php
include("../config/auth.php");
include("../config/database.php");

checkUser();

$id = $_GET['id'];

$ticket = $conn->query("
SELECT bookings.*, trains.*, train_classes.class_name
FROM bookings
JOIN trains ON bookings.train_id = trains.id
JOIN train_classes ON bookings.class_id = train_classes.id
WHERE bookings.id = $id
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>E-Ticket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10">

    <div class="bg-white shadow-2xl rounded-3xl overflow-hidden">

        <div class="bg-blue-900 text-white p-8">
            <h1 class="text-4xl font-bold">TRAIN E-TICKET</h1>
            <p>RailBook Digital Boarding Pass</p>
        </div>

        <div class="p-8 grid md:grid-cols-2 gap-8">

            <div>
                <h2 class="text-2xl font-bold mb-6">
                    <?= $ticket['passenger_name'] ?>
                </h2>

                <div class="space-y-3">
                    <p><b>Route:</b> <?= $ticket['origin'] ?> → <?= $ticket['destination'] ?></p>
                    <p><b>Train:</b> <?= $ticket['train_name'] ?></p>
                    <p><b>Class:</b> <?= $ticket['class_name'] ?></p>
                    <p><b>Seat:</b> <?= $ticket['seat_number'] ?></p>
                    <p><b>Status:</b>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded">
                            <?= $ticket['status'] ?>
                        </span>
                    </p>
                </div>
            </div>

            <div class="flex flex-col items-center justify-center">

                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=TICKET<?= $ticket['id'] ?>">

                <div class="mt-6 text-center">
                    <div class="tracking-widest text-2xl font-bold">
                        ||| || |||| || ||||
                    </div>
                    <p class="mt-2">BOARDING CODE #<?= $ticket['id'] ?></p>
                </div>
            </div>

        </div>
    </div>

    <div class="mt-8 text-center">
        <a href="history.php"
            class="bg-blue-900 text-white px-8 py-3 rounded-xl">
            My Booking History
        </a>
    </div>

</div>

</body>
</html>