<?php
session_start();
include "config/db.php";

/* LOGIN CHECK */
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

/* PREVENT DOUBLE SUBMIT */
$chk = mysqli_query($conn,
    "SELECT has_attempted FROM students WHERE id='$student_id'");
$row = mysqli_fetch_assoc($chk);

if ($row['has_attempted'] == 1) {
    header("Location: result.php");
    exit();
}

$score = 0;

if (isset($_POST['ans'])) {

    foreach ($_POST['ans'] as $qid => $ans) {

        /* HANDLE MULTI ANSWER */
        if (is_array($ans)) {
            sort($ans);
            $ans = implode(",", $ans);
        }

        /* STORE ANSWER */
        mysqli_query($conn,
            "INSERT INTO answers (student_id, question_id, answer)
             VALUES ('$student_id','$qid','$ans')");

        /* GET CORRECT ANSWER */
        $res = mysqli_query($conn,
            "SELECT correct_answer FROM questions WHERE id='$qid'");
        $row = mysqli_fetch_assoc($res);

        if ($row) {
            $correctArr = explode(",", $row['correct_answer']);
            sort($correctArr);
            $correct = implode(",", $correctArr);

            if ($ans === $correct) {
                $score += 15;
            }
        }
    }
}

$result = ($score >= 700) ? "PASS" : "FAIL";

/* STORE RESULT */
mysqli_query($conn,
    "INSERT INTO results (student_id, score, result)
     VALUES ('$student_id','$score','$result')");

/* LOCK EXAM */
mysqli_query($conn,
    "UPDATE students SET has_attempted=1 WHERE id='$student_id'");

header("Location: result.php");
exit();
