<?php
session_start();
include "../config/db.php";

/* ADMIN SECURITY CHECK */
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

/* FETCH ALL FEEDBACK */
$feedbacks = mysqli_query($conn,
    "SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Feedback</title>
<link rel="stylesheet" href="../css/style.css">

<style>
.table-box {
    width: 1000px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: left;
}
th {
    background: #232f3e;
    color: #fff;
}
</style>
</head>

<body>

<div class="container table-box">
    <h2>User Feedback & MCQ Issues</h2>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>PDF</th>
            <th>Date</th>
            <th>Action</th> <!-- Added -->
        </tr>

        <?php 
        if (mysqli_num_rows($feedbacks) == 0) {
            echo "<tr><td colspan='6' align='center'>No feedback found</td></tr>";
        }

        while ($row = mysqli_fetch_assoc($feedbacks)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
            <td>
                <?php if ($row['pdf_file']) { ?>
                    <a href="../uploads/<?php echo $row['pdf_file']; ?>" target="_blank">
                        Download
                    </a>
                <?php } else { ?>
                    No File
                <?php } ?>
            </td>
            <td><?php echo $row['created_at']; ?></td>

            <!-- Added Delete Button -->
            <td>
                <a href="delete_feedback.php?id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Delete this feedback?');"
                   style="color:red;font-weight:bold;">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <button type="button" onclick="window.history.back();" class="btn-cancel">
    Cancel
</button>
</div>
</body>
</html>
