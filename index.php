<?php
session_start();
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Domů</title>
</head>
<body>

<?php if (isset($_SESSION["username"])): ?>

    <h2>Vítejte, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
    <a href="logout.php">Odhlásit se</a>

<?php else: ?>

    <h2>Nejste přihlášen.</h2>
    <a href="login.php">Přihlásit se</a><br>
    <a href="register.php">Registrovat se</a>

<?php endif; ?>

</body>
</html>
