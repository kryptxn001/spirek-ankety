 
<?php
session_start();


require_once "backend.php";
global $conn;

verifySession();

$user_id = $_SESSION['user_id'];
$session_token = $_SESSION['session_token'];

if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$stmt = $conn->prepare("SELECT session_token FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$token = $stmt->get_result()->fetch_column();

if ($token !== $session_token) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $answers = array_filter($_POST['answers']);

    if (empty($title)) {
        $error = "Nadpis / otázka je povinná.";
    } elseif (count($answers) < 2) {
        $error = "Minimálně 2 odpovědi.";
    } elseif (count($answers) > 8) {
        $error = "Maximálně 8 odpovědí.";
    } else {
        $stmt = $conn->prepare("INSERT INTO polls (title, description, creator) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $description, $user_id);
        if ($stmt->execute()) {
            $poll_id = $stmt->insert_id;

            $stmt2 = $conn->prepare("INSERT INTO poll_answers (parent, answer) VALUES (?, ?)");
            foreach ($answers as $answer) {
                $stmt2->bind_param("is", $poll_id, $answer);
                $stmt2->execute();
            }

            header("Location: index.php?poll_created=1");
            exit;
        } else {
            $error = "Nepodařilo se vytvořit anketu: " . $conn->error;
        }
    }
}
?>

<link rel="stylesheet" href="createpoll.css">
<div class="login-container">
<a href=".">Zpět</a>
<h2>Vytvořte novou anketu.</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
    <label>Název / otázka:</label><br>
    <input type="text" name="title" maxlength="255" required><br><br>

    <label>Popisek (nepovinný):</label><br>
    <textarea name="description" rows="4" cols="50"></textarea><br><br>

    <label>Možné odpovědi (2–8):</label><br>
    <?php 
        for ($i = 0; $i < 8; $i++) {
            echo "<input type='text' name='answers[]' placeholder=".($i+1)." maxlength='255'><br>";
        } 
    ?>

    <br>
    <input type="submit" value="Create Poll">
</form>
</div>