<?php
include("../config/database.php");

$train_id = $_GET['id'];

$classes = $conn->query("SELECT * FROM train_classes");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Select Class</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-5xl mx-auto py-10">

    <h1 class="text-3xl font-bold mb-8">Choose Train Class</h1>

    <div class="grid md:grid-cols-3 gap-6">
        <?php while($class = $classes->fetch_assoc()): ?>
            <div class="bg-white shadow-xl rounded-2xl p-8">

                <h2 class="text-2xl font-bold mb-4">
                    <?= $class['class_name'] ?>
                </h2>

                <p class="text-3xl text-blue-900 font-bold mb-6">
                    Rp <?= number_format($class['price']) ?>
                </p>

                <a href="checkout.php?train=<?= $train_id ?>&class=<?= $class['id'] ?>"
                    class="block text-center bg-blue-900 text-white p-3 rounded-lg">
                    Choose
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>