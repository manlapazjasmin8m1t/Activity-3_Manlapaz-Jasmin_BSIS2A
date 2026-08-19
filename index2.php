<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MY PROFILE</title>
</head>

<body>

<?php

    // My Information
    $me = [
        "name" => "Jasmin C. Manlapaz",
        "age" => 22,
        "address" => "Malolos, Bulacan",
        "hobbies" => "Watching Movies",
        "dream_job" => "Data Analyst",
        "course" => "BSIS",
        "school" => "Bulacan Polytechnic College"
    ];

    echo "Name: " . $me['name'];
    echo "<br>Age: " . $me['age'];
    echo "<br>Address: " . $me['address'];
    echo "<br>Hobbies: " . $me['hobbies'];
    echo "<br>Dream Job: " . $me['dream_job'];
    echo "<br>Course: " . $me['course'];
    echo "<br>School: " . $me['school'];

    echo "<br><br>";

    print "<i>I am " . $me['name'] . " a " . $me['course'] .
          " student of " . $me['school'] . ".</i>";

?>

</body>
</html>