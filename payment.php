<?php
include("../config/auth.php");
include("../config/database.php");

checkUser();

$id = $_GET['id'];

$booking = $conn->query("
SELECT bookings.*, train_classes.class_name
FROM bookings
JOIN train_classes ON bookings.class_id = train_classes.id
WHERE bookings.id = $id
")->fetch_assoc();
if(strtotime($booking['payment_deadline']) < time() && $booking['status']=="Pending"){
    $conn->query("UPDATE bookings SET status='Cancelled' WHERE id=$id");
}
if(isset($_POST['pay'])){
    $conn->query("
        UPDATE bookings
        SET status='Success'
        WHERE id=$id
    ");

    $conn->query("
        INSERT INTO payments
        (booking_id,payment_method,amount,paid_at)
        VALUES
        ($id,'Bank Transfer',{$booking['total_price']},NOW())
    ");

    header("Location: ticket.php?id=".$id);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

<div class="max-w-xl mx-auto mt-12 bg-white shadow-2xl rounded-2xl p-8">

    <h1 class="text-3xl font-bold mb-6">Payment</h1>

    <div class="bg-blue-50 p-5 rounded-xl mb-6">
        <p class="mb-2">Booking ID: <b>#<?= $booking['id'] ?></b></p>
        <p class="mb-2">Class: <b><?= $booking['class_name'] ?></b></p>
        <p>Total: <b>Rp <?= number_format($booking['total_price']) ?></b></p>
    </div>

    <div class="bg-red-50 p-5 rounded-xl mb-6">
        <h2 class="font-bold text-red-700">Payment Deadline</h2>
        <p id="countdown" class="text-2xl font-bold mt-2">Loading...</p>
    </div>

    <form method="POST">
        <button name="pay"
            class="w-full bg-green-600 text-white p-4 rounded-xl font-bold">
            Simulate Payment Success
        </button>
    </form>
</div>

<script>
let deadline = new Date("<?= $booking['payment_deadline'] ?>").getTime();

let timer = setInterval(function() {
    let now = new Date().getTime();
    let distance = deadline - now;

    if(distance < 0){
        clearInterval(timer);
        document.getElementById("countdown").innerHTML = "EXPIRED";
        return;
    }

    let hours = Math.floor(distance / (1000*60*60));
    let minutes = Math.floor((distance % (1000*60*60))/(1000*60));
    let seconds = Math.floor((distance % (1000*60))/1000);

    document.getElementById("countdown").innerHTML =
        hours + "h " + minutes + "m " + seconds + "s ";
},1000);
</script>

</body>
</html>