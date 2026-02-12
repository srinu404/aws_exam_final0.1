<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<link rel="stylesheet" href="css/style.css">

<style>
.dashboard-box {
    width: 500px;
    text-align: center;
}

.option-btn {
    display: block;
    width: 100%;
    padding: 14px;
    margin: 15px 0;
    background: #ff9900;
    color: #232f3e;
    font-weight: bold;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}

.option-btn:hover {
    background: #e68900;
}
</style>
</head>

<body>

<div class="container dashboard-box">
    <h2>Welcome Student</h2>

    <a href="exam.php" class="option-btn">
        Take Exam
    </a>

    <a href="prepare.php" class="option-btn">
        Prepare for Exam
    </a>

    <a href="result.php" class="option-btn">
        View Result
    </a>

    <a href="login.php" class="btn-cancel">
        Cancel
    </a>
</div>

</body>
</html>
