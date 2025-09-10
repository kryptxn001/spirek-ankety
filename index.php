<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="index.css">
    <title>Špírek - Ankety PHP</title>
</head>
<body>
    <?php 

    require_once "backend.php";

    if (!isset($_SESSION['user_id'], $_SESSION['session_token'])) {
        echo "<div class='not-logged-in'>Nejsi přihlášený. Přihlaš nebo registruj se <a href='./login.php'>zde</a></div><br><br><br><br>";
    } else {
        include "header.php";
    }
    $polls = getAllPolls();
    ?>

    <h1 style="text-align: center;">Nejnovější ankety</h1>
    <div class='flex-poll-container'>
    <?php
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