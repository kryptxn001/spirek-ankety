<?php
session_start();
require_once 'backend.php';

if (isset($_SESSION['user_id'], $_SESSION['session_token'])) {
    header("Location: .");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (strlen($username) < 3 || strlen($password) < 6) {
        $error = "Jméno je moc krátké";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Toto jméno je již zabrané";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $passwordHash);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $error = "Registrace se nepovedla: " . $conn->error;
            }
        }
    }
}
?>

<div class="login-container">
<h2>Register</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<link rel="stylesheet" href="login.css">
<form method="post">
    <input type="text" name="username" placeholder="Jméno" required><br>
    <input type="password" name="password" placeholder="Heslo" required><br>
    <input type="submit" value="Zaregistrovat">
</form>
<p>Už máte účet? <a href="login.php">Přihlašte se zde</a></p>
</div>
