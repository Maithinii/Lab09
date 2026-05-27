<?php
require_once "settings.php";

$dbconn = mysqli_connect($host, $user, $pwd, $sql_db);

if (!$dbconn) 
    {
    die("<p>Unable to connect to the database.</p>");
}

$query = "SELECT * FROM cars";
$result = mysqli_query($dbconn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cars List</title>

    <style>
        table 
        {
            border-collapse: collapse;
            width: 80%;
        }

        th, td 
        {
            border: 1px solid black;
            padding: 8px;
        }

        th 
        {
            background-color: lightgray;
        }
    </style>
</head>

<body>

<h1>Used Cars List</h1>

<?php

if ($result && mysqli_num_rows($result) > 0) 
    {

    echo "<table>";

    echo "<tr>";
    echo "<th>Car ID</th>";
    echo "<th>Make</th>";
    echo "<th>Model</th>";
    echo "<th>Price</th>";
    echo "<th>Year</th>";
    echo "</tr>";

    while ($row = mysqli_fetch_assoc($result)) 
        {

        echo "<tr>";
        echo "<td>" . $row['car_id'] . "</td>";
        echo "<td>" . $row['make'] . "</td>";
        echo "<td>" . $row['model'] . "</td>";
        echo "<td>" . $row['price'] . "</td>";
        echo "<td>" . $row['yom'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";

} else 
{

    echo "<p>There are no cars to display.</p>";
}

mysqli_close($dbconn);

?>

</body>
</html>