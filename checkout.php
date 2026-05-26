<?php
include("../config/auth.php");
include("../config/database.php");

checkUser();

$user = $_SESSION['user'];

$train_id = $_GET['train'];
$class_id = $_GET['class'];

$class = $conn->query("SELECT * FROM train_classes WHERE id=$class_id")->fetch_assoc();

if(isset($_POST['checkout'])){

    $name = $_POST['passenger_name'];
    $seat = "A".rand(1,40);
    $deadline = date('Y-m-d H:i:s', strtotime('+1 hour'));

    $stmt = $conn->prepare("
    INSERT INTO bookings
    (user_id,train_id,class_id,passenger_name,seat_number,booking_date,payment_deadline,total_price)
    VALUES (?,?,?,?,?,CURDATE(),?,?)
    ");

    $stmt->bind_param(
        "iiisssd",
        $user['id'],
        $train_id,
        $class_id,
        $name,
        $seat,
        $deadline,
        $class['price']
    );

    $stmt->execute();

    $booking_id = $conn->insert_id;

    header("Location: payment.php?id=".$booking_id);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

<div class="max-w-xl mx-auto mt-16 bg-white p-8 rounded-2xl shadow-xl">

    <h1 class="text-3xl font-bold mb-6">Checkout</h1>

    <form method="POST">
        <input type="text"
               name="passenger_name"
               placeholder="Passenger Name"
               class="w-full border p-3 rounded mb-4"
               required>

        <div class="bg-gray-100 p-4 rounded mb-4">
            <p>Class: <b><?= $class['class_name'] ?></b></p>
            <p>Price: <b>Rp <?= number_format($class['price']) ?></b></p>
        </div>

        <button name="checkout"
            class="w-full bg-blue-900 text-white p-3 rounded-lg">
            Continue Payment
        </button>
    </form>

</div>

</body>
</html>