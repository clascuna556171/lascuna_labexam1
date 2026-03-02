<?php
session_start();
include "db.php";

$error = "";
$student = null;

if (!isset($_GET['id']) && !isset($_POST['student_id'])) {
    header("Location: index.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : intval($_POST['student_id']);

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $sql = "SELECT * FROM students WHERE student_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$student) {
        $_SESSION['message'] = "Student not found.";
        $_SESSION['msg_type'] = "error";
        header("Location: index.php");
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    if (empty($full_name) || empty($email)) {
        $error = "Full Name and Email are required.";
        $student = [
            'student_id' => $id,
            'full_name' => $full_name,
            'email' => $email,
            'phone' => $phone,
            'course' => $course
        ];
    } else {
     
        $sql = "UPDATE students SET full_name = ?, email = ?, phone = ?, course = ? WHERE student_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $full_name, $email, $phone, $course, $id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message'] = "Student updated successfully!";
            $_SESSION['msg_type'] = "success";
            header("Location: index.php");
            exit();
        } else {
            $error = "Error updating student: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Student</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <div class="page-header">
    <h2>Edit Student</h2>
    <p>Update student details below</p>
  </div>

  <?php if ($error): ?>
    <div class="alert error"><?= $error; ?></div>
  <?php endif; ?>

  <form method="POST" action="">
    <input type="hidden" name="student_id" value="<?= $student['student_id']; ?>">

    <div class="form-group">
      <label for="full_name">Full Name <span class="required">*</span></label>
      <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($student['full_name']); ?>" required>
    </div>

    <div class="form-group">
      <label for="email">Email <span class="required">*</span></label>
      <input type="email" id="email" name="email" value="<?= htmlspecialchars($student['email']); ?>" required>
    </div>

    <div class="form-group">
      <label for="phone">Phone</label>
      <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($student['phone']); ?>">
    </div>

    <div class="form-group">
      <label for="course">Course</label>
      <input type="text" id="course" name="course" value="<?= htmlspecialchars($student['course']); ?>">
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Update Student</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>


</body>
</html>