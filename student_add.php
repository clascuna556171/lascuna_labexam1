<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    // Validation
    if (empty($full_name) || empty($email)) {
        $error = "Full Name and Email are required.";
    } else {
        // Insert into database
        $sql = "INSERT INTO students (full_name, email, phone, course) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $full_name, $email, $phone, $course);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message'] = "Student added successfully!";
            $_SESSION['msg_type'] = "success";
            header("Location: index.php");
            exit();
        } else {
            $error = "Error adding student: " . mysqli_error($conn);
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
  <title>Add Student</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <div class="page-header">
    <h2>Add New Student</h2>
    <p>Fill in the student details below</p>
  </div>

  <?php if ($error): ?>
    <div class="alert error"><?= $error; ?></div>
  <?php endif; ?>

  <form method="POST" action="">
    <div class="form-group">
      <label for="full_name">Full Name <span class="required">*</span></label>
      <input type="text" id="full_name" name="full_name" value="<?= isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" required>
    </div>

    <div class="form-group">
      <label for="email">Email <span class="required">*</span></label>
      <input type="email" id="email" name="email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
    </div>

    <div class="form-group">
      <label for="phone">Phone</label>
      <input type="text" id="phone" name="phone" value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
    </div>

    <div class="form-group">
      <label for="course">Course</label>
      <input type="text" id="course" name="course" value="<?= isset($_POST['course']) ? htmlspecialchars($_POST['course']) : ''; ?>">
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Add Student</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>


</body>
</html>
