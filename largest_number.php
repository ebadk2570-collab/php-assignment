<?php

$num1 = $_POST['num1'] ?? null;
$num2 = $_POST['num2'] ?? null;
$num3 = $_POST['num3'] ?? null;

if ($num1 !== null && $num2 !== null && $num3 !== null) {

    if ($num1 >= $num2 && $num1 >= $num3) {
        echo "Largest Number is: $num1";
    } elseif ($num2 >= $num1 && $num2 >= $num3) {
        echo "Largest Number is: $num2";
    } else {
        echo "Largest Number is: $num3";
    }
}

?>

<form method="post">
    Number 1:
    <input type="number" name="num1" required><br><br>

    Number 2:
    <input type="number" name="num2" required><br><br>

    Number 3:
    <input type="number" name="num3" required><br><br>

    <button type="submit">Find Largest</button>
</form>