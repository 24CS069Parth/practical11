<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM students WHERE id = $id";
    mysqli_query($conn, $sql);
}

header("Location: index.php?deleted=1");
exit();
?>
