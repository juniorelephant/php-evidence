<!DOCTYPE html>
<html>
<head>
    <title>Factorial Calculator</title>
</head>
<body>

<form method="post">
    Search Factorial: <input type="number" name="number" required>
    <input type="submit" name="calculate" value="Calculate">
</form>

<?php
if (isset($_POST['calculate'])) {
    $number = intval($_POST['number']);

    if ($number < 0) {
        echo "negetive number is not a factorial number";
        exit;
    }

    $factorial = 1;
    for ($i = 1; $i <= $number; $i++) {
        $factorial *= $i;
    }

    echo $number . " of factorial is : " . $factorial;
}
?>

</body>
</html>
