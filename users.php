<?php
session_start();
require_once "backend.php";

global $conn;
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (!isset($_GET['user'])) {
    die("Špatné uživatelské jméno.");
}

$user_name = $_GET['user'];

$stmt = $conn->prepare("SELECT username, bio, profile_picture FROM users WHERE username = ?");
$stmt->bind_param("s", $user_name);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("Uživatel nenalezen.");
}

$profile_picture = $user['profile_picture'] ? htmlspecialchars($user['profile_picture']) : './assets/default-profile-pic.jpg';

$bio = trim($user['bio']);
if ($bio === '') {
    $bio = 'Nemá žádný popisek';
} else {
    $bio = nl2br(htmlspecialchars($bio));
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($user['username']) ?> - Profil</title>
    <link rel="stylesheet" href="users.css">
</head>
<body>
    <a href=".">Zpět</a>
    <div class="profile-container">
        
        <img src="<?= $profile_picture ?>" alt="Profile Picture" class="profile-picture"><br>
        <h2><?= htmlspecialchars($user['username']) ?></h2>
        <p class="bio"><?= $bio ?></p>
    </div>

    <h2>Jejich ankety</h2>

    <div class='flex-poll-container'>
    <?php 
        $polls = getPollsByCreator($user['username']);
        foreach ($polls as $poll) {
            $disabled = !(isset($_SESSION['user_id'])) || didVote($poll["poll_id"], $_SESSION['user_id']) ? "disabled" : "";
            echo "<form method='post' action='vote.php'>";

                echo "<a href='/users.php?user=".$poll["creator"]."'>".$poll["creator"]."</a><br>";
                echo "<label class='poll_title'>".$poll["title"]."</label><br>";

                foreach ($poll["answers"] as $answer) {
                    echo "<input type='radio' ".$disabled." class='poll_answer_radio' name='answer_id' value='".$answer["id"]."' required>";
                    echo "<label for='answer".$answer["id"]."'>".$answer["answer"]." - ".$answer["votes"]."</label><br>";
                        
                }
                
                echo "<input type='hidden' name='poll_id' value='".$poll["poll_id"]."'>";
                echo "<input type='submit' class='poll_submit_btn' ".$disabled." value='Hlasovat' "." >";
            echo "</form>";
        }
    ?>
    </div>
</body>
</html>
