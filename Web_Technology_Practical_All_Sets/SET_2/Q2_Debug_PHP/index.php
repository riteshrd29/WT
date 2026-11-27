<!DOCTYPE html>
<html>
    <body>
        <form method="post">Enter Name: <input name="username"><button name="submit">Submit</button>
    </form>
    <?php if (isset($_POST["submit"])) {
        $n = trim($_POST["username"]);
        echo $n !== ""
            ? "Welcome " . htmlspecialchars($n)
            : "Please enter your name";
    } ?>
</body>
</html>