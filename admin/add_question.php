<?php
session_start();
include "../config/db.php";

/* ADMIN SECURITY */
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if (isset($_POST['add'])) {

    // Normalize question to avoid duplicates
    $question = strtolower(trim($_POST['question']));
    $question = preg_replace('/\s+/', ' ', $question);

    $type = $_POST['type']; // single | multiple
    $correct = strtoupper(trim($_POST['correct']));

    /* DUPLICATE CHECK */
    $check = mysqli_query($conn,
        "SELECT id FROM questions WHERE question='$question'");

    if (mysqli_num_rows($check) > 0) {

        $message = "❌ This question already exists.";

    } else {

        /* INSERT QUESTION */
        $insert = mysqli_query($conn,
            "INSERT INTO questions (question, type, correct_answer)
             VALUES ('$question', '$type', '$correct')");

        if ($insert) {

            $qid = mysqli_insert_id($conn);

            /* INSERT OPTIONS */
            foreach ($_POST['options'] as $key => $opt) {
                $opt = trim($opt);
                mysqli_query($conn,
                    "INSERT INTO options (question_id, option_text, option_value)
                     VALUES ('$qid','$opt','$key')");
            }

            $message = "✅ Question added successfully.";
        } else {
            $message = "❌ Failed to add question.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Question</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">
<h2>Add Exam Question</h2>

<?php if ($message) { ?>
<p style="text-align:center;color:red;"><?php echo $message; ?></p>
<?php } ?>

<form method="post">

<textarea name="question" placeholder="Enter question" required></textarea>

<label>Question Type</label>
<select name="type" required>
    <option value="single">Single Answer</option>
    <option value="multiple">Multiple Answer</option>
</select>

<input type="text" name="options[A]" placeholder="Option A" required>
<input type="text" name="options[B]" placeholder="Option B" required>
<input type="text" name="options[C]" placeholder="Option C" required>
<input type="text" name="options[D]" placeholder="Option D" required>

<input type="text"
       name="correct"
       placeholder="Correct Answer (A or A,B)"
       required>

<button name="add">Add Question</button>
<br>
<button type="button" onclick="window.history.back();" class="btn-cancel">
    Cancel
</button>


</form>
</div>

</body>
</html>