<!DOCTYPE html>
<html>
<head>
    <title>Student Utility System</title>
</head>

<body style="text-align:center; font-family:Arial;">

<?php

function computeAverage($mid, $final) {
    return ($mid + $final) / 2;
}


function equivalentGrade($avg) {
    
    return round(1 + (3 * ($avg / 100)), 2);
}

function remark($avg) {
    if ($avg >= 1.5) {
        return "PASS";
    } elseif ($avg >= 1) {
        return "INC";
    } else {
        return "FAIL";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = htmlspecialchars($_POST["id"]);
    $name = htmlspecialchars($_POST["name"]);
    $section = htmlspecialchars($_POST["section"]);
    $subject = htmlspecialchars($_POST["subject"]);
    $mid = $_POST["mid"];
    $final = $_POST["final"];

    $avg = computeAverage($mid, $final);
    $eq = equivalentGrade($avg);
    $remark = remark($avg);

    echo "<h3>Student Result</h3><hr>";
    echo "Student ID: $id <br>";
    echo "Name: $name <br>";
    echo "Section: $section <br>";
    echo "Subject: $subject <br><br>";

    echo "Midterm Grade: $mid <br>";
    echo "Final Grade: $final <br>";
    echo "<strong>Average Grade: $avg</strong><br>";
    echo "Equivalent Grade: $eq <br>";
    echo "Remark: $remark <br>";
}
?>

<hr>

<form method="post">
    Student ID: <input type="text" name="id" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Section: <input type="text" name="section" required><br><br>
    Subject: <input type="text" name="subject" required><br><br>
    Midterm Grade: <input type="number" name="mid" min="0" max="100" required><br><br>
    Final Grade: <input type="number" name="final" min="0" max="100" required><br><br>

    <button type="submit">Compute</button>
</form>

</body>
</html>
