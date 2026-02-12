<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<title>AWS Cloud Practitioner Exam</title>
<link rel="stylesheet" href="css/style.css">

<style>
.dashboard {
    width: 100%;
    max-width: 1000px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    padding: 20px;
}

.card {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 40px rgba(0,0,0,0.2);
}

.card h3 {
    margin-bottom: 15px;
    color: #232f3e;
    font-size: 20px;
}

.card p {
    font-size: 15px;
    margin-bottom: 20px;
    line-height: 1.6;
}

.card a {
    display: block;
    padding: 10px;
    margin: 8px 0;
    background: #ff9900;
    color: #232f3e;
    font-weight: bold;
    border-radius: 6px;
    text-decoration: none;
    transition: 0.3s;
}

.card a:hover {
    background: #e68a00;
}

.contact-btn {
    background: #555 !important;
    color: #fff !important;
}

.logout-btn {
    background: #d3d3d3 !important;
    color: #000 !important;
}

.logout-btn:hover {
    background: #bcbcbc !important;
}
</style>
</head>

<body>

<div class="container dashboard">

    <!-- Exam Information -->
    <div class="card">
        <h3>Exam Information</h3>
        <p>
            Exam Name: AWS Cloud Practitioner<br>
            Total Questions: 65<br>
            Time Duration: 90 Minutes<br>
            Total Score: 1000<br>
            Passing Score: 700
        </p>

        <a href="contact.php" class="contact-btn">
            Contact / Feedback
        </a>
    </div>

    <!-- Student Section -->
    <div class="card">
        <h3>Student Access</h3>
        <p>
            New students must register first.  
            Registered students can login and attend the exam.
        </p>

        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    </div>

    <!-- Admin Panel -->
    <div class="card">
        <h3>Admin Panel</h3>
<br>
        <?php if (isset($_SESSION['admin'])) { ?>
            <p>Admin authenticated. You can manage questions.</p>

            <a href="admin/add_question.php">Upload Questions</a>
            <a href="admin/bulk_upload.php">Bulk Upload Questions</a>
            <a href="admin/view_feedback.php">View Feedback</a>
            <a href="admin/manage_questions.php">Manage Questions</a>
            <a href="admin/manage_students.php">Manage Students</a>
            <a href="admin/view_results.php">View Results</a>
            <a href="admin/admin_register.php">Admin Register</a>
            <a href="admin/manage_materials.php">Manage Materials</a>



            <a href="admin/logout.php" class="logout-btn">
                Logout
            </a>

        <?php } else { ?>
            <p>Only Admin are allowed to Add (or) Update</p><br>
            <a href="admin/admin_login.php">Admin Login</a>
        <?php } ?>
    </div>

</div>

</body>
</html>
