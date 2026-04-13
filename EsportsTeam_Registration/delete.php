<?php
include('connectDB.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "UPDATE esports_teams SET isActive = 0 WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: index.php");
    exit();
}
?>