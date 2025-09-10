<?php
session_start();
require_once 'backend.php';

if (isset($_SESSION['user_id'], $_SESSION['session_token'])) {
    header("Location: .");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password_hash FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password_hash'])) {

        $token = bin2hex(random_bytes(32));
        $stmt = $conn->prepare("UPDATE users SET session_token = ? WHERE id = ?");
        $stmt->bind_param("si", $token, $user['id']);
        $stmt->execute();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['session_token'] = $token;

        header("Location: index.php");
        exit;
    } else {
        $error = "Špatné přihlašovací údaje";
    }
}
?>
<?php if (!empty($error)) echo "<p>$error</p>"; ?>
<link rel="stylesheet" href="login.css">
<div class="login-container">
<h2>Login</h2>
<form method="post">
    <input type="text" name="username" placeholder="Jméno" required><br>
    <input type="password" name="password" placeholder="Heslo" required><br>
    <input type="submit" value="Přihlásit se">
</form>
<p>Nemáte účet? <a href="register.php">Zaregistrujte se</a></p>
</div>