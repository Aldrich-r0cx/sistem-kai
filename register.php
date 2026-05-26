<?php
session_start();
include("../config/database.php");

if(isset($_POST['register'])){

    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s",$email);
    $check->execute();
    $exists = $check->get_result();

    if($exists->num_rows > 0){
        $error = "Email already registered";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO users(full_name,email,password,role)
            VALUES(?,?,?,'user')
        ");
        $stmt->bind_param("sss",$name,$email,$password);

        if($stmt->execute()){
            header("Location: ../login.php");
            exit;
        } else {
            $error = "Register failed";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex justify-center items-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-md">
    <h1 class="text-3xl font-bold mb-6">Register</h1>

    <?php if(isset($error)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name" class="w-full border p-3 rounded mb-4" required>
        <input type="email" name="email" placeholder="Email" class="w-full border p-3 rounded mb-4" required>
        <input type="password" name="password" placeholder="Password" class="w-full border p-3 rounded mb-4" required>

        <button name="register" class="w-full bg-blue-900 text-white p-3 rounded">
            Register
        </button>
    </form>
</div>
</body>
</html> 