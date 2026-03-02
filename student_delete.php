<?php
session_start();
include "db.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

$sql = "DELETE FROM students WHERE student_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['message'] = "Student deleted successfully!";
    $_SESSION['msg_type'] = "success";
} else {
    $_SESSION['message'] = "Error deleting student: " . mysqli_error($conn);
    $_SESSION['msg_type'] = "error";
}

mysqli_stmt_close($stmt);
header("Location: index.php");
exit();
?>
