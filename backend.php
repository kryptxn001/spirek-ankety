<?php 
    $conn = new mysqli("localhost", "root", "", "spirek-ankety");

    function getPoll(int $id) {
        global $conn;

        if($conn->connect_error) {
            return("Chyba spojení");
        }

        $sql = $conn->prepare("SELECT 
            p.id AS id,
            p.title,
            p.description,
            u.username AS creator,
            q.id AS answer_id,
            q.answer,
            COUNT(v.id) AS votes
            FROM polls p
            INNER JOIN users u ON p.creator = u.id
            INNER JOIN poll_answers q ON q.parent = p.id
            LEFT JOIN answer_votes v ON v.answer_id = q.id
            WHERE p.id = ?
            GROUP BY q.id;");
        $sql->bind_param("i",$id);
        $sql->execute();

        $poll = [];
        $poll["answers"] = [];

        $rawresults = $sql->get_result();
        while ($row = $rawresults->fetch_assoc()) {
            if (empty($poll["title"])) {
                $poll["poll_id"] = $row["id"];
                $poll["title"] = $row["title"];
                $poll["description"] = $row["description"];
                $poll["creator"] = $row["creator"];
            }

            $poll["answers"][] = [
                "id" => $row["answer_id"],
                "answer" => $row["answer"],
                "votes" => (int)$row["votes"]
            ];
        }

        return (array) $poll;
    }

    function getAllPolls() {
        global $conn;

        if ($conn->connect_error) {
            return "Chyba spojení";
        }

        $sql = $conn->prepare("
            SELECT 
                p.id AS poll_id,
                p.title,
                p.description,
                u.username AS creator,
                q.id AS answer_id,
                q.answer,
                COUNT(v.id) AS votes
            FROM polls p
            INNER JOIN users u ON p.creator = u.id
            INNER JOIN poll_answers q ON q.parent = p.id
            LEFT JOIN answer_votes v ON v.answer_id = q.id
            GROUP BY p.id, q.id
            ORDER BY p.id DESC
        ");

        $sql->execute();

        $results = $sql->get_result();

        $polls = [];
        while ($row = $results->fetch_assoc()) {
            $poll_id = $row['poll_id'];

            if (!isset($polls[$poll_id])) {
                $polls[$poll_id] = [
                    "poll_id" => $poll_id,
                    "title" => $row["title"],
                    "description" => $row["description"],
                    "creator" => $row["creator"],
                    "answers" => []
                ];
            }

            $polls[$poll_id]["answers"][] = [
                "id" => $row["answer_id"],
                "answer" => $row["answer"],
                "votes" => (int)$row["votes"]
            ];
        }

        return array_values($polls);
    }

    function getPollsByCreator(string $username) {
        global $conn;

        if ($conn->connect_error) {
            return "Chyba spojení";
        }

        $sql = $conn->prepare("
            SELECT 
                p.id AS poll_id,
                p.title,
                p.description,
                u.username AS creator,
                q.id AS answer_id,
                q.answer,
                COUNT(v.id) AS votes
            FROM polls p
            INNER JOIN users u ON p.creator = u.id
            INNER JOIN poll_answers q ON q.parent = p.id
            LEFT JOIN answer_votes v ON v.answer_id = q.id
            WHERE u.username = ?
            GROUP BY p.id, q.id
            ORDER BY p.id DESC
        ");

        $sql->bind_param("s", $username);
        $sql->execute();

        $results = $sql->get_result();
        $polls = [];

        while ($row = $results->fetch_assoc()) {
            $poll_id = $row['poll_id'];

            if (!isset($polls[$poll_id])) {
                $polls[$poll_id] = [
                    "poll_id" => $poll_id,
                    "title" => $row["title"],
                    "description" => $row["description"],
                    "creator" => $row["creator"],
                    "answers" => []
                ];
            }

            $polls[$poll_id]["answers"][] = [
                "id" => $row["answer_id"],
                "answer" => $row["answer"],
                "votes" => (int)$row["votes"]
            ];
        }

        return array_values($polls);
    }



    function getUser(int $id) {
        global $conn;

        if($conn->connect_error) {
            return("Chyba spojení");
        }

        $sql = $conn->prepare("SELECT * FROM users WHERE users.id=?");
        $sql->bind_param("i",$id);
        $sql->execute();

        return $sql->get_result()->fetch_assoc();
    }

    function didVote(int $poll_id, int $user_id) {
        global $conn;

        if($conn->connect_error) {
            return("Chyba spojení");
        }

        $sql = $conn->prepare("SELECT 1 
            FROM answer_votes v
            INNER JOIN poll_answers a ON v.answer_id = a.id
            WHERE a.parent = ? AND v.user_id = ?
            LIMIT 1");
        $sql->bind_param("ii",$poll_id,$user_id);
        $sql->execute();

        $result = $sql->get_result();

        return $result->num_rows > 0;

    }

    function verifySession() {
        if (!isset($_SESSION['user_id'], $_SESSION['session_token'])) {
            header("Location: login.php");
            exit;
        }

        $user_id = $_SESSION['user_id'];
        global $conn;
        if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

        $stmt = $conn->prepare("SELECT session_token FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $token = $stmt->get_result()->fetch_column();

        if ($token !== $_SESSION['session_token']) {
            session_unset();
            session_destroy();
            header("Location: login.php");
            exit;
        }
    }
?>