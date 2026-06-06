<?php

$number = $_POST['number'] ?? null;

if ($number !== null) {
    if ($number % 2 == 0) {
        echo "$number is an Even Number";
    } else {
        echo "$number is an Odd Number";
    }
}

?>

<form method="post">
    Enter Number:
    <input type="number" name="number" required>
    <button type="submit">Check</button>
</form>