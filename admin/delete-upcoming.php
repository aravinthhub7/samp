<?php
include("../db_conn.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize ID

    try {
        // Delete record from database
        $stmt = $conn->prepare("DELETE FROM upcoming_events WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            echo "deleted"; // success
        } else {
            echo "error"; // record not found
        }

    } catch (PDOException $e) {
        echo "error"; // database error
    }

} else {
    echo "error"; // ID not provided
}

exit;
?>
