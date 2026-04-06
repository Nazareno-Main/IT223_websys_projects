<!DOCTYPE html>
<html>
<head>
    <title>Module 5 PHP Form</title>
</head>

<body style="
    font-family: Arial;
    background: linear-gradient(135deg, #000000, #434343);
    color: #ffffff;
    padding: 20px;
">

<!-- TITLE -->
<h2 style="
    text-align:center;
    letter-spacing:2px;
    margin-bottom:20px;
">
    PHP Module 5 Interactive System
</h2>

<!-- FORM CARD -->
<form method="POST" style="
    max-width:500px;
    margin:auto;
    padding:25px;
    border-radius:15px;
    background:#111;
    box-shadow:0 0 20px rgba(255,255,255,0.1);
">

    <!-- INPUT STYLE -->
    <?php
    function inputStyle() {
        return "width:95%; padding:10px; margin-top:5px; border:none; border-radius:8px;
        outline:none; background:#222; color:#fff;";
    }
    ?>

    <label>Name:</label>
    <input type="text" name="name" style="<?php echo inputStyle(); ?>"><br><br>

    <label>Message:</label>
    <input type="text" name="message" style="<?php echo inputStyle(); ?>"><br><br>

    <label>Number:</label>
    <input type="number" name="number" style="<?php echo inputStyle(); ?>"><br><br>

    <label>Score:</label>
    <input type="number" name="score" style="<?php echo inputStyle(); ?>"><br><br>

    <label>Word (Palindrome Test):</label>
    <input type="text" name="word" style="<?php echo inputStyle(); ?>"><br><br>

    <!-- BUTTON -->
    <input type="submit" name="submit" value="Submit" style="
        width:100%;
        padding:12px;
        border:none;
        border-radius:10px;
        background:linear-gradient(135deg, #ffffff, #888);
        color:#000;
        font-weight:bold;
        cursor:pointer;
        transition:0.3s;
    "
    onmouseover="this.style.opacity='0.7'"
    onmouseout="this.style.opacity='1'">
</form>

<?php

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $message = $_POST['message'];
    $number = $_POST['number'];
    $score = $_POST['score'];
    $word = $_POST['word'];

    // SECTION STYLE FUNCTION
    function sectionBox($title) {
        return "<div style='
            margin:25px auto;
            padding:20px;
            max-width:700px;
            background:#111;
            border-radius:15px;
            box-shadow:0 0 15px rgba(255,255,255,0.1);
        '>
        <h3 style='border-bottom:1px solid #555; padding-bottom:5px;'>$title</h3>";
    }

    function endBox() {
        return "</div>";
    }

    // ================= STRINGS =================
    echo sectionBox("STRINGS");

    $fullMessage = "Hello " . $name . "! " . $message;

    echo "<p>Original: $fullMessage</p>";
    echo "<p>Uppercase: " . strtoupper($fullMessage) . "</p>";
    echo "<p>Length: " . strlen($fullMessage) . "</p>";
    echo "<p>Word Count: " . str_word_count($fullMessage) . "</p>";

    echo endBox();

    // ================= DATE =================
    echo sectionBox("DATE");
    echo "<p>Today: " . date("l, F d, Y") . "</p>";
    echo endBox();

    // ================= FUNCTIONS =================
    echo sectionBox("FUNCTIONS");

    function greet($name, $greet = "Hello") {
        return $greet . ", " . $name . "!";
    }

    echo "<p>" . greet($name) . "</p>";

    function isPalindrome($word) {
        $clean = strtolower(preg_replace("/[^a-zA-Z0-9]/", "", $word));
        return $clean === strrev($clean);
    }

    if (isPalindrome($word)) {
        echo "<p style='color:lightgreen;'>$word is a palindrome</p>";
    } else {
        echo "<p style='color:#ff6b6b;'>$word is NOT a palindrome</p>";
    }

    echo endBox();

    // ================= SELECTION =================
    echo sectionBox("SELECTION");

    function getGrade($score) {
        if ($score >= 90) return "A";
        elseif ($score >= 80) return "B";
        elseif ($score >= 70) return "C";
        elseif ($score >= 60) return "D";
        else return "F";
    }

    echo "<p>Score: $score - Grade: <b>" . getGrade($score) . "</b></p>";

    $day = date("D");

    echo "<p>";
    switch ($day) {
        case "Mon": echo "Start of the week"; break;
        case "Fri": echo "Weekend is near"; break;
        case "Sat":
        case "Sun": echo "Weekend"; break;
        default: echo "Regular day";
    }
    echo "</p>";

    echo endBox();

    // ================= LOOPS =================
    echo sectionBox("LOOPS");

    echo "<p><b>Multiplication Table of $number</b></p>";
    for ($i = 1; $i <= 10; $i++) {
        echo "<p>$number x $i = " . ($number * $i) . "</p>";
    }

    echo "<p><b>Counting (1–5)</b></p>";
    $i = 1;
    while ($i <= 5) {
        echo "<p>Number: $i</p>";
        $i++;
    }

    echo "<p><b>Sample Scores</b></p>";
    $scores = [95, 82, 71, 60, 45];

    foreach ($scores as $s) {
        echo "<p>Score: $s - Grade: " . getGrade($s) . "</p>";
    }

    echo endBox();

    // ================= FINAL OUTPUT =================
    echo sectionBox("FINAL OUTPUT");

    $final = "User $name scored $score";
    $final .= " (Grade: " . getGrade($score) . ")";

    echo "<p style='
        font-size:18px;
        font-weight:bold;
        text-align:center;
        color:#00ffcc;
    '>" . strtoupper($final) . "</p>";

    echo endBox();
}

?>

</body>
</html>