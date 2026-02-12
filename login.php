<?php
session_start();
include "config/db.php";

$error = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = mysqli_query($conn,
        "SELECT * FROM students WHERE email='$email'");

    $row = mysqli_fetch_assoc($res);

    if ($row && password_verify($password, $row['password'])) {

        $_SESSION['student_id'] = $row['id'];

        // 🔐 ONE-TIME EXAM LOGIC
        if ($row['has_attempted'] == 1) {
            header("Location: student_dashboard.php");
        } else {
            header("Location: student_dashboard.php");

        }
        exit();

    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Student Login</h2>

    <?php if ($error) { ?>
        <p style="color:red;text-align:center;">
            <?php echo $error; ?>
        </p>
    <?php } ?>

    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>  <br>

    <a href="index.php" class="btn-cancel">Cancel</a>

    <div class="link">
        <a href="register.php">New user? Register</a>
    </div>
    
</div>

</body>
</html>
