<?php
session_start();
include("config/database.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password,$user['password'])){

        if($user['role'] == 'admin'){
            $_SESSION['admin'] = $user;
            header("Location: admin/dashboard.php");
        } else {
            $_SESSION['user'] = $user;
            header("Location: user/dashboard.php");
        }

    } else {
        $error = "Invalid credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex justify-center items-center min-h-screen">

<div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
    <h1 class="text-3xl font-bold mb-6 text-center">Login</h1>

    <?php if(isset($error)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email"
            placeholder="Email"
            class="w-full border p-3 rounded mb-4" required>

        <input type="password" name="password"
            placeholder="Password"
            class="w-full border p-3 rounded mb-4" required>

        <button name="login"
            class="w-full bg-blue-900 text-white p-3 rounded-lg">
            Login
        </button>
    </form>
    <p class="text-center mt-4">
    Don't have an account?
    <a href="user/register.php" class="text-blue-700 font-semibold">
        Register here
    </a>
</p>
</div>

</body>
</html>