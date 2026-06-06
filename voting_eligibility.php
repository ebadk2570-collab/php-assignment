<?php

$age = $_POST['age'] ?? null;

if ($age !== null) {

    if ($age >= 18) {
        echo "You are eligible to vote.";
    } else {
        echo "You are not eligible to vote.";
    }
}

?>

<form method="post">
    Enter Your Age:
    <input type="number" name="age" required>
    <button type="submit">Check</button>
</form>