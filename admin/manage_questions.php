<?php
session_start();
include "../config/db.php";

/* ADMIN CHECK */
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

/* SEARCH LOGIC */
$search = "";
$where = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE question LIKE '%$search%' OR id LIKE '%$search%'";
}

/* FETCH QUESTIONS */
$questions = mysqli_query($conn,
    "SELECT * FROM questions $where ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Questions</title>
<link rel="stylesheet" href="../css/style.css">

<style>
.table-box { width: 1100px; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 10px; border: 1px solid #ccc; }
th { background:#232f3e; color:#fff; }
a.btn {
    padding: 5px 10px;
    background:#ff9900;
    color:#000;
    text-decoration:none;
    border-radius:4px;
}
a.del { background:red; color:#fff; }
.search-box {
    margin-bottom: 15px;
}
.search-box input {
    width: 300px;
    padding: 8px;
}

</style>
</head>

<body>

<div class="container table-box">
<h2>Manage Exam Questions</h2>

<!-- 🔍 SEARCH BAR -->
<form method="get" class="search-box">
    
    <input type="text"
           name="search"
           placeholder="Search by question or ID"
           value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
    <button type="button" onclick="window.history.back();" class="btn-cancel">
    Cancel
</button>
    
    <a href="manage_questions.php">Reset</a>
    
</form>

<table>
<tr>
    <th>ID</th>
    <th>Question</th>
    <th>Type</th>
    <th>Correct</th>
    <th>Actions</th>
</tr>

<?php
if (mysqli_num_rows($questions) == 0) {
    echo "<tr><td colspan='5' style='text-align:center;'>No questions found</td></tr>";
}

while ($q = mysqli_fetch_assoc($questions)) {
?>
<tr>
    <td><?php echo $q['id']; ?></td>
    <td><?php echo htmlspecialchars($q['question']); ?></td>
    <td><?php echo $q['type']; ?></td>
    <td><?php echo $q['correct_answer']; ?></td>
    <td>
        <a class="btn" href="edit_question.php?id=<?php echo $q['id']; ?>">Edit</a>
        <a class="btn del"
           href="delete_question.php?id=<?php echo $q['id']; ?>"
           onclick="return confirm('Delete this question?')">
           Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>
