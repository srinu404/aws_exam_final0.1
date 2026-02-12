<?php
include "../config/db.php";

$msg = "";
$error = "";

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check duplicate
    $check = mysqli_query($conn,
        "SELECT id FROM admins WHERE username='$username'");

    if (mysqli_num_rows($check) > 0) {
        $error = "Username already exists";
    } else {

        mysqli_query($conn,
            "INSERT INTO admins (username, password)
             VALUES ('$username', '$password')");

        $msg = "Admin registered successfully ✔";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Registration</title>
<link rel="stylesheet" href="../css/style.css">
<style>
.admin-link-btn {
    display: block;
    width: 100%;
    background: #ff9900;
    color: #232f3e;
    padding: 12px;
    text-align: center;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    margin-top: 12px;
    transition: 0.3s ease;
}

.admin-link-btn:hover {
    background: #e68900;
}

</style>

</head>
<body>

<div class="container">
    <h2>Admin Registration</h2>

    <?php if ($error) { ?>
        <p style="color:red;text-align:center;"><?php echo $error; ?></p>
    <?php } ?>

    <?php if ($msg) { ?>
        <p style="color:green;text-align:center;"><?php echo $msg; ?></p>
    <?php } ?>

    <form method="post">
        <input type="text" name="username"
               placeholder="Admin Username" required>

        <input type="password" name="password"
               placeholder="Admin Password" required>
<br>
        <button type="submit" name="register">Register</button>

        <a href="manage_admins.php" class="admin-link-btn">
    Manage Admin's
</a>
<br>
        <button type="button" onclick="window.history.back();" class="btn-cancel">
    Cancel
</button>
    </form>
</div>

</body>
</html>
