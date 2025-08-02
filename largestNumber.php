<!DOCTYPE html>
<html>
<head>
    <title>Find Largest Number</title>
</head>
<body>

<form method="post">  
    Find Largest:
    <input type="text" name="numbers" required placeholder="Enter numbers separated by commas:">
    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($_POST['submit'])) {
    $input = $_POST['numbers'];
    $numbersArray = explode(',', $input);

    $cleanNumbers = [];
    foreach ($numbersArray as $num) {
        $num = trim($num);
        if (is_numeric($num)) {
            $cleanNumbers[] = $num;
        }
    }

    if (count($cleanNumbers) == 0) {
        echo "Please enter valid numbers.";
    } else {
        // max() বাদ দিয়ে নিজে লজিক দিয়ে বড় সংখ্যা বের করছি
        $largest = $cleanNumbers[0];
        foreach ($cleanNumbers as $number) {
            if ($number > $largest) {
                $largest = $number;
            }
        }
        echo "The largest number is: " . $largest;
    }
}
?>

</body>
</html>
