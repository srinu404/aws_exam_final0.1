<?php
session_start();
include "../config/db.php";

/* ADMIN SECURITY */
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

/* FETCH STUDENTS */
$students = mysqli_query($conn,
    "SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Students</title>
<link rel="stylesheet" href="../css/style.css">

<style>
.table-box {
    width: 1100px;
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
    <h2>Registered Students</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Registered Date</th>
            <th>Action</th>
        </tr>

        <?php 
        if (mysqli_num_rows($students) == 0) {
            echo "<tr><td colspan='6' align='center'>No students found</td></tr>";
        }

        while ($row = mysqli_fetch_assoc($students)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>

            <td>
                <?php 
                echo date("d-m-Y h:i:s A", strtotime($row['created_at']));
                ?>
            </td>

            <td>
                <a href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a> |
                <a href="delete_student.php?id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Delete this student?');"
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
