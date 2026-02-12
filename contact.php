<?php
include "config/db.php";

$msg = "";

if (isset($_POST['send'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $pdfName = NULL;

    // Handle PDF upload
    if (!empty($_FILES['pdf']['name'])) {

        $folder = "uploads/";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $pdfName = time() . "_" . basename($_FILES['pdf']['name']);
        $target = $folder . $pdfName;

        move_uploaded_file($_FILES['pdf']['tmp_name'], $target);
    }

    mysqli_query($conn,
        "INSERT INTO contact_messages (name, email, message, pdf_file)
         VALUES ('$name', '$email', '$message', '$pdfName')"
    );

    $msg = "Your message has been sent successfully ✔";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Us</title>
<link rel="stylesheet" href="css/style.css">

<style>
.contact-box {
    width: 600px;
}
</style>
</head>

<body>

<div class="container contact-box">
    <h2>Contact / Feedback</h2>

    <p>
        Use this page to:
        <ul>
            <li>Report mistakes in MCQs</li>
            <li>Share additional AWS questions</li>
            <li>Upload PDF question sets</li>
        </ul>
    </p>

    <?php if ($msg) { ?>
        <p style="color:green;text-align:center;">
            <?php echo $msg; ?>
        </p>
    <?php } ?>

    <form method="post" enctype="multipart/form-data">

        <input type="text" name="name"
               placeholder="Your Name" required>

        <input type="email" name="email"
               placeholder="Your Email" required>

        <textarea name="message"
                  placeholder="Describe the mistake or share feedback"
                  rows="5" required></textarea>

        <label>Upload PDF (optional)</label>
        <input type="file" name="pdf" accept=".pdf">

        <button type="submit" name="send">
            Send Message
        </button>
        <br>
        <a href="index.php" class="btn-cancel">Cancel</a>

    </form>
</div>

</body>
</html>
