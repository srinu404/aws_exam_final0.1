<?php
ini_set('session.cookie_lifetime', 0);
ini_set('session.gc_maxlifetime', 600);
session_start();

include "../config/db.php";

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $res = mysqli_query($conn,
        "SELECT * FROM admins WHERE username='$username'");

    $row = mysqli_fetch_assoc($res);

    if ($row && password_verify($password, $row['password'])) {

        $_SESSION['admin'] = $row['id'];
        header("Location: ../index.php");
        exit();

    } else {
        $error = "Invalid admin username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <h2>Admin Login</h2>

    <?php if ($error) { ?>
        <p style="color:red;text-align:center;">
            <?php echo $error; ?>
        </p>
    <?php } ?>

    <form method="post">
        <input type="text" name="username"
               placeholder="Admin Username" required>

        <input type="password" name="password"
               placeholder="Admin Password" required>

        <button type="submit" name="login">Login</button>
        <br>

        <a href="../index.php" class="btn-cancel">Cancel</a>
    </form>
</div>

</body>
</html>
