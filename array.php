<?php
$countries = [
    "Bangladesh" => "Dhaka",
    "India" => "New Delhi",
    "Pakisthan" => "Islamabad",
    "Iran" => "Tehran",
    "Bahrain" => "Manama"
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Country Name</th>
                <th>Capital</th>
            </tr>
            <tbody>
                <?php foreach($countries as $countryname => $capital){ ?>
                <tr>
                    <td><?= $countryname ?></td>
                    <td><?= $capital ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </thead>
    </table>
</body>
</html>