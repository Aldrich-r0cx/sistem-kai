<?php
include("../config/auth.php");
include("../config/database.php");
checkUser();

$origin = $_GET['origin'] ?? '';
$destination = $_GET['destination'] ?? '';

$stmt = $conn->prepare("
SELECT * FROM trains
WHERE origin=? AND destination=?
");

$stmt->bind_param("ss",$origin,$destination);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

<div class="max-w-5xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-8">Available Trains</h1>

    <?php if($result->num_rows == 0): ?>
        <div class="bg-yellow-100 p-4 rounded">
            No train found.
        </div>
    <?php endif; ?>

    <?php while($train = $result->fetch_assoc()): ?>
        <div class="bg-white p-6 rounded-xl shadow mb-4">
            <h2 class="text-xl font-bold"><?= $train['train_name'] ?></h2>
            <p><?= $train['origin'] ?> → <?= $train['destination'] ?></p>

            <a href="select_class.php?id=<?= $train['id'] ?>"
               class="inline-block mt-4 bg-blue-900 text-white px-5 py-2 rounded">
               Book Now
            </a>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>