<?php
include("../db_conn.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Fetch file name
    $stmt = $conn->prepare("SELECT file_name FROM annual_reports WHERE id = ?");
    $stmt->execute([$id]);
    $file_name = $stmt->fetchColumn();
    $stmt = null;

    // Delete file if exists
    if ($file_name && file_exists("../uploads/" . $file_name)) {
        if (!unlink("../uploads/" . $file_name)) {
            echo "file_error"; // File deletion failed
            exit;
        }
    }

    // Delete DB record
    $stmt = $conn->prepare("DELETE FROM annual_reports WHERE id = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        echo "deleted"; // Success
    } else {
        echo "error"; // DB record not found
    }
    exit;
}

// ID not provided
echo "error";
exit;
