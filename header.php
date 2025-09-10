<header>
    <?php 
    require_once "backend.php";
    $user = getUser($_SESSION['user_id'])["username"];
    echo "<a href='/users.php?user=".$user."'>".$user."</a>"; ?>
    <a href="createpoll.php"><img width="20px" src="./assets/plus.svg"></a>
    <a href="logout.php">Odhlásit se</a>
</header><br><br><br>