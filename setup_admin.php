<?php

include 'config.php';

$message = "";

if(isset($_POST['create_admin'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if(strlen($password) < 12) {

        $message = "Password must contain at least 12 characters.";

    } else {

        $check = $conn->query(
            "SELECT COUNT(*) FROM admins"
        )->fetchColumn();

        if($check > 0) {

            $message = "Admin already exists.";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO admins(username,password)
                 VALUES(?,?)"
            );

            $stmt->execute([
                $username,
                $hashedPassword
            ]);

            $message = "Admin created successfully.";

        }

    }

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Create Admin</title>
<link rel="stylesheet" href="/travarsa_cubicle/assets/style.css">
</head>

<body class="auth-page">

<div class="auth-card">

<h2>Create Admin Account</h2>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">

<input
type="text"
name="username"
placeholder="Admin Username"
required
>

<input
type="password"
name="password"
placeholder="Password (minimum 12 characters)"
required
>

<button name="create_admin">
Create Admin
</button>

</form>

</div>

</body>
</html>