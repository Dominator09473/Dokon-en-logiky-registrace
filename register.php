<?php
session_start();
require_once "database.php";



if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username === "" || $password === "") {
        $error = "Vyplňte všechna pole.";
    } else {
        // Zkontroluj, zda uživatel existuje
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Uživatel již existuje.";
        } else {
            // Hash hesla
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Vložení uživatele
            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("s", $username, $hashed);
            $stmt->execute();

            // Automatické přihlášení
            $_SESSION["username"] = $username;

            header("Location: index.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Registrace</title>
</head>
<body>
    <h2>Registrace</h2>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <label>Uživatelské jméno:</label><br>
        <input type="text" name="username"><br><br>

        <label>Heslo:</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit">Registrovat</button>
    </form>

    <p>Už máte účet? <a href="login.php">Přihlásit se</a></p>
</body>
</html>
