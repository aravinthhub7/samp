<?php
include("../db_conn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $link = trim($_POST['link']);

    if (!empty($title) && !empty($description) && !empty($link)) {
        try {
            $stmt = $conn->prepare("INSERT INTO upcoming_events (title, description, link) 
                                    VALUES (:title, :description, :link)");
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':link', $link);

            if ($stmt->execute()) {
                // Optional: success message
            } else {
                echo "error";
            }
        } catch (PDOException $e) {
            echo "dberror";
        }
    } else {
        echo "empty";
    }
}

header("Location:dash.php");
exit;
?>
