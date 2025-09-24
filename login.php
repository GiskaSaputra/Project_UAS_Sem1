<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $users = file('pengguna.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($users as $user) {
        list($user_name, $user_pass) = explode(':', $user);
        if ($username == $user_name && $password == $user_pass) {
            $_SESSION['loggedin'] = true;
            header("Location: buat-data.html");
            exit();
        }
    }
    $error = "Username atau password salah!";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>LOGIN</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>LOGIN</h2>
        <?php if (isset($error))
            echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST">
            USERNAME: <input type="text" name="username" required><br>
            PASSWORD: <input type="password" name="password" required><br>
            <input class="tombol" type="submit" value="Login">
        </form>
    </div>
</body>

</html>
