<?php
include("../config/auth.php");
checkUser();
$user = $_SESSION['user'];

?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

<nav class="bg-blue-900 text-white p-4 flex justify-between">
    <h1 class="text-xl font-bold">RailBook User</h1>

    <div>
        <a href="history.php" class="mr-4">My Tickets</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="max-w-6xl mx-auto mt-10">

    <div class="bg-white shadow-xl rounded-2xl p-8 mb-8">
        <h2 class="text-3xl font-bold">
            Welcome, <?= $user['full_name']; ?>
        </h2>

        <p class="text-gray-500 mt-2">
            Search and book train tickets here.
        </p>
    </div>

    <div class="bg-white shadow-xl rounded-2xl p-8">

        <h2 class="text-2xl font-bold mb-6">Book Ticket</h2>

        <form action="booking.php" method="GET" class="grid grid-cols-3 gap-4">

            <select name="origin" class="border p-3 rounded" required>
                <option value="">Origin</option>
                <option>Jakarta</option>
                <option>Bandung</option>
                <option>Yogyakarta</option>
                <option>Surabaya</option>
                <option>Malang</option>
            </select>

            <select name="destination" class="border p-3 rounded" required>
                <option value="">Destination</option>
                <option>Jakarta</option>
                <option>Bandung</option>
                <option>Yogyakarta</option>
                <option>Surabaya</option>
                <option>Malang</option>
            </select>

            <input type="date" name="date" class="border p-3 rounded" required>

            <button class="col-span-3 bg-blue-900 text-white p-3 rounded">
                Search Train
            </button>
        </form>

    </div>
</div>
</body>
</html>