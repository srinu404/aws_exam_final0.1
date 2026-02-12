<?php
session_start();
include "../config/db.php";

/* ADMIN SECURITY */
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

/* FETCH RESULTS WITH STUDENT DETAILS */
$results = mysqli_query($conn,
    "SELECT r.*, s.name, s.email 
     FROM results r
     JOIN students s ON r.student_id = s.id
     ORDER BY r.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Results</title>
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
    text-align: center;
}
th {
    background: #232f3e;
    color: #fff;
}
.pass {
    color: green;
    font-weight: bold;
}
.fail {
    color: red;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="container table-box">
    <h2>Student Exam Results</h2>

    <table>
        <tr>
            <th>Student Name</th>
            <th>Email</th>
            <th>Score</th>
            <th>Result</th>
            <th>Date</th>
        </tr>

<?php
if (mysqli_num_rows($results) == 0) {
    echo "<tr><td colspan='5'>No results found</td></tr>";
}

while ($row = mysqli_fetch_assoc($results)) {
?>
        <tr>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo $row['score']; ?> / 1000</td>
            <td class="<?php echo strtolower($row['result']); ?>">
                <?php echo $row['result']; ?>
            </td>
            <td>
<?php echo date("d-m-Y h:i:s A", strtotime($row['created_at'])); ?>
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
