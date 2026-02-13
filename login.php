<?php
session_start();
require_once "database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($hashed);
        $stmt->fetch();

        if (password_verify($password, $hashed)) {
            $_SESSION["username"] = $username;
            header("Location: index.php");
            exit;
        } else {
            $error = "Nesprávné heslo.";
        }
    } else {
        $error = "Uživatel neexistuje.";
    }
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Přihlášení</title>
</head>
<body>
    <h2>Přihlášení</h2>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <label>Uživatelské jméno:</label><br>
        <input type="text" name="username"><br><br>

        <label>Heslo:</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit">Přihlásit se</button>
    </form>

    <p>Nemáte účet? <a href="register.php">Registrovat se</a></p>
</body>
</html>
