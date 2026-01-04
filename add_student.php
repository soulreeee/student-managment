<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $roll  = $_POST['roll'];
    $class = $_POST['studentClass'];

    $sql = "INSERT INTO students (name, roll_no, class)
            VALUES ('$name', '$roll', '$class')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

