<!DOCTYPE html><html><body><h2>Student Registration</h2>
<form method="post">Name: <input name="name" required><br><br>Roll: <input name="roll" required><br><br>Course: <input name="course" required><br><br><button name="submit">Submit</button></form>
<?php if (isset($_POST["submit"])) {
    $s = [
        "Name" => $_POST["name"],
        "Roll No" => $_POST["roll"],
        "Course" => $_POST["course"],
    ];
    echo '<table border="1"><tr><th>Field</th><th>Details</th></tr>';
    foreach ($s as $k => $v) {
        echo "<tr><td>" .
            $k .
            "</td><td>" .
            htmlspecialchars($v) .
            "</td></tr>";
    }
    echo "</table>";
} ?>
</body></html>