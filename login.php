<?php

include 'config.php';

$error = "";

if(isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM admins WHERE username=?"
    );

    $stmt->execute([$username]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if($admin && password_verify(
        $password,
        $admin['password']
    )) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];

        $_SESSION['admin_name'] = $admin['username'];

        header("Location: admin.php");

        exit();

    } else {

        $error = "Invalid username or password.";

    }

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Login</title>

<link rel="stylesheet" href="/travarsa_cubicle/assets/style.css">

</head>

<body class="auth-page">

<div class="auth-card">

<h2>Travarsa Admin</h2>

<p>Sign in to manage assignments.</p>

<p class="error">
<?= htmlspecialchars($error) ?>
</p>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required
>

<input
type="password"
name="password"
placeholder="Password"
required
>

<button name="login">
Login
</button>

</form>

<a href="index.php">Back to website</a>

</div>

</body>

</html>