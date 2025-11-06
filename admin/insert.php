    <?php
    include("../db_conn.php"); // Make sure this creates $conn as PDO

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $file = $_FILES['pdf'];

        if ($file['error'] === 0) {
            $fileName = time() . "_" . basename($file['name']);
            $filePath = "../uploads/" . $fileName;
            $fileSize = round($file['size'] / 1024, 2) . " KB";
            $uploadDate = date("Y-m-d");

            if (move_uploaded_file($file['tmp_name'], $filePath)) {
                // PDO insert
                $stmt = $conn->prepare("INSERT INTO annual_reports (title, description, file_name, file_size, upload_date) VALUES (:title, :description, :file_name, :file_size, :upload_date)");
                $stmt->bindParam(':title', $title);
                $stmt->bindParam(':description', $description);
                $stmt->bindParam(':file_name', $fileName);
                $stmt->bindParam(':file_size', $fileSize);
                $stmt->bindParam(':upload_date', $uploadDate);

                if ($stmt->execute()) {
                    // Optional: success message
                } else {
                    echo "Database error!";
                }
            } else {
                echo "Failed to move uploaded file!";
            }
        } else {
            echo "Please select a valid PDF!";
        }
    }

    header("Location: dash.php");
    exit;
    ?>
