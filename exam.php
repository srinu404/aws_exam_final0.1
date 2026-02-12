<?php
session_start();
include "config/db.php";

/* LOGIN CHECK */
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

/* ONE ATTEMPT CHECK */
$chk = mysqli_query($conn,
    "SELECT has_attempted FROM students WHERE id='$student_id'");
$row = mysqli_fetch_assoc($chk);

if ($row && $row['has_attempted'] == 1) {
    header("Location: result.php");
    exit();
}

/* FETCH QUESTIONS */
$questions = mysqli_query($conn,
    "SELECT * FROM questions ORDER BY RAND() LIMIT 65");
?>

<!DOCTYPE html>
<html>
<head>
<title>AWS Cloud Practitioner Exam</title>
<link rel="stylesheet" href="css/style.css">

<style>

/* FULL SCREEN EXAM */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}

.exam-box {
    width: 100%;
    min-height: 100vh;
    background: #ffffff;
    padding: 40px 80px;
    box-sizing: border-box;
}

.exam-box h2 {
    text-align: center;
    color: #232f3e;
}

.timer {
    text-align: right;
    font-weight: bold;
    color: #e53935;
    font-size: 18px;
    margin-bottom: 25px;
}

.question-box {
    display: none;
    padding: 30px;
    background: #f9fafc;
    border-radius: 12px;
    border-left: 6px solid #ff9900;
}

.question-box.active {
    display: block;
}

.question-box p {
    font-size: 18px;
    margin-bottom: 20px;
}

.options label {
    display: block;
    padding: 14px 18px;
    margin: 12px 0;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #ddd;
    cursor: pointer;
    transition: 0.3s ease;
}

.options label:hover {
    background: #fff4e5;
    border-color: #ff9900;
}

.options input {
    margin-right: 10px;
}

.nav-btns {
    display: flex;
    justify-content: center;   /* center buttons */
    gap: 20px;                 /* space between buttons */
    margin-top: 35px;
}


button {
    padding: 12px 30px;
    font-size: 15px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s ease;
}

.nav-btns button:first-child {
    background: #ccc;
}

.nav-btns button:first-child:hover {
    background: #999;
}

.nav-btns button:last-child {
    background: #ff9900;
}

.nav-btns button:last-child:hover {
    background: #e68900;
}

#submitBtn {
    width: 100%;
    margin-top: 25px;
    background: #2e7d32;
    color: #fff;
}

#submitBtn:hover {
    background: #1b5e20;
}

</style>
</head>

<body>

<div class="container exam-box">
    <h2>AWS Cloud Practitioner Exam</h2>
    <div class="timer" id="timer">Time Left: 90:00</div>

    <form method="post" action="submit_exam.php" id="examForm">

<?php
$qno = 1;
while ($q = mysqli_fetch_assoc($questions)) {

    /* 🔑 FINAL FIX:
       - Use DB type
       - OR auto-detect "Select TWO / THREE" in question text
    */
    $isMultiple =
        ($q['type'] === 'multiple') ||
        stripos($q['question'], 'select two') !== false ||
        stripos($q['question'], 'select three') !== false;

    $inputType = $isMultiple ? 'checkbox' : 'radio';
    $nameAttr  = $isMultiple
        ? "ans[{$q['id']}][]"
        : "ans[{$q['id']}]";
?>

    <div class="question-box <?php echo ($qno === 1) ? 'active' : ''; ?>">

        <p>
            <strong>Question <?php echo $qno; ?>:</strong>
            <?php echo htmlspecialchars($q['question']); ?>
        </p>

        <div class="options">
            <?php
            $opts = mysqli_query($conn,
                "SELECT * FROM options WHERE question_id='{$q['id']}'");
            while ($op = mysqli_fetch_assoc($opts)) {
            ?>
                <label>
                    <input type="<?php echo $inputType; ?>"
                           name="<?php echo $nameAttr; ?>"
                           value="<?php echo $op['option_value']; ?>">
                    <?php echo htmlspecialchars($op['option_text']); ?>
                </label>
            <?php } ?>
        </div>

    </div>

<?php
    $qno++;
}
?>

        <div class="nav-btns">
            <button type="button" onclick="prevQuestion()">Previous</button> 
            <button type="button" onclick="nextQuestion()">Next</button>
        </div>

        <button type="submit"
                id="submitBtn"
                style="display:none;margin-top:20px;">
            Submit Exam
        </button>
<br>
        <button type="button" onclick="window.history.back();" class="btn-cancel">
    Cancel
</button>

    </form>
</div>

<script src="js/timer.js"></script>

<script>
let current = 0;
let questions = document.querySelectorAll(".question-box");

function showQuestion(i) {
    questions.forEach(q => q.classList.remove("active"));
    questions[i].classList.add("active");

    document.getElementById("submitBtn").style.display =
        (i === questions.length - 1) ? "block" : "none";
}

function nextQuestion() {
    if (current < questions.length - 1) {
        current++;
        showQuestion(current);
    }
}

function prevQuestion() {
    if (current > 0) {
        current--;
        showQuestion(current);
    }
}
</script>

</body>
</html>