<?php
    session_start();
    require_once "backend.php";

    verifySession();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer_id'])) {
        $answer_id = intval($_POST['answer_id']);

        $stmt = $conn->prepare("SELECT parent FROM poll_answers WHERE id = ?");
        $stmt->bind_param("i", $answer_id);
        $stmt->execute();
        $poll_id = $stmt->get_result()->fetch_column();

        if (!$poll_id) {
            die("Invalid answer selected.");
        }

        $stmt = $conn->prepare("
            SELECT 1 
            FROM answer_votes v
            INNER JOIN poll_answers a ON v.answer_id = a.id
            WHERE a.parent = ? AND v.user_id = ?
            LIMIT 1
        ");
        $stmt->bind_param("ii", $poll_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            die("You have already voted in this poll.");
        }

        $stmt = $conn->prepare("INSERT INTO answer_votes (answer_id, user_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $answer_id, $user_id);
        if ($stmt->execute()) {
            header("Location: index.php?poll_id={$poll_id}&voted=1");
            exit;
        } else {
            die("Failed to record vote.");
        }
    } else {
        die("No answer selected.");
    }
?>