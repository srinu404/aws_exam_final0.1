<?php
session_start();
include "config/db.php";

/* LOGIN CHECK */
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

/* FETCH RESULT */
$res = mysqli_query($conn,
    "SELECT * FROM results
     WHERE student_id='$student_id'
     ORDER BY id DESC LIMIT 1");
$result = mysqli_fetch_assoc($res);

/* FETCH ANSWERS */
$answers = mysqli_query($conn,
    "SELECT a.question_id,
            a.answer AS user_answer,
            q.question,
            q.correct_answer
     FROM answers a
     JOIN questions q ON a.question_id = q.id
     WHERE a.student_id='$student_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam Result</title>
<link rel="stylesheet" href="css/style.css">

<style>
.review { width: 900px; }
.correct { color: green; font-weight: bold; }
.wrong { color: red; font-weight: bold; }
ul { margin-left: 20px; }
hr { margin: 15px 0; }
</style>
</head>

<body>

<div class="container review">

<h2>Exam Result</h2>

<p style="text-align:center;font-size:20px;">
    Score: <strong><?php echo $result['score']; ?> / 1000</strong>
</p>

<p style="text-align:center;font-size:24px;
color:<?php echo ($result['result']=='PASS')?'green':'red'; ?>">
<?php echo $result['result']; ?>
</p>

<hr>

<?php
$qno = 1;
while ($row = mysqli_fetch_assoc($answers)) {

    /* NORMALIZE USER ANSWERS */
    $userArr = (strpos($row['user_answer'], ',') !== false)
        ? explode(",", $row['user_answer'])
        : str_split($row['user_answer']);

    /* NORMALIZE CORRECT ANSWERS */
    $correctArr = (strpos($row['correct_answer'], ',') !== false)
        ? explode(",", $row['correct_answer'])
        : str_split($row['correct_answer']);
?>

<p>
<strong>Q<?php echo $qno++; ?>.</strong>
<?php echo htmlspecialchars($row['question']); ?>
</p>

<p>Your Answer:</p>
<ul>
<?php
foreach ($userArr as $ua) {

    $opt = mysqli_query($conn,
        "SELECT option_text FROM options
         WHERE question_id='{$row['question_id']}'
         AND option_value='$ua'");
    $optRow = mysqli_fetch_assoc($opt);

    if ($optRow) {
        $class = in_array($ua, $correctArr) ? 'correct' : 'wrong';

        echo "<li class='$class'>$ua) "
             . htmlspecialchars($optRow['option_text']) .
             "</li>";
    }
}
?>
</ul>

<p>Correct Answer:</p>
<ul>
<?php
foreach ($correctArr as $ca) {

    $opt = mysqli_query($conn,
        "SELECT option_text FROM options
         WHERE question_id='{$row['question_id']}'
         AND option_value='$ca'");
    $optRow = mysqli_fetch_assoc($opt);

    if ($optRow) {
        echo "<li class='correct'>$ca) "
             . htmlspecialchars($optRow['option_text']) .
             "</li>";
    }
}
?>
</ul>

<hr>

<?php } ?>
<button type="button" onclick="window.history.back();" class="btn-cancel">
    Cancel
</button>
</div>

</body>
</html>
