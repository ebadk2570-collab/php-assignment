<?php

$marks = $_POST['marks'] ?? null;

if ($marks !== null) {

    if ($marks >= 80) {
        echo "Grade A";
    } elseif ($marks >= 70) {
        echo "Grade B";
    } elseif ($marks >= 60) {
        echo "Grade C";
    } elseif ($marks >= 50) {
        echo "Grade D";
    } else {
        echo "Grade F";
    }
}

?>

<form method="post">
    Enter Marks:
    <input type="number" name="marks" required>
    <button type="submit">Get Grade</button>
</form>