<?php
session_start();
include "db.php";

$sql = "SELECT * FROM students ORDER BY student_id DESC";
$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration - Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <div class="page-header">
    <h2>Dashboard</h2>
    <p>Student Registration System</p>
  </div>

  <?php if (isset($_SESSION['message'])): ?>
    <div class="alert <?= $_SESSION['msg_type'] ?>">
      <?= $_SESSION['message']; ?>
    </div>
    <?php unset($_SESSION['message']); unset($_SESSION['msg_type']); ?>
  <?php endif; ?>

  <div class="actions">
    <a href="student_add.php" class="btn btn-primary">+ Add New Student</a>
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Course</th>
        <th>Created At</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $row['student_id']; ?></td>
            <td><?= htmlspecialchars($row['full_name']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['phone']); ?></td>
            <td><?= htmlspecialchars($row['course']); ?></td>
            <td><?= $row['created_at']; ?></td>
            <td class="actions-cell">
              <a href="student_edit.php?id=<?= $row['student_id']; ?>" class="btn btn-edit">Edit</a>
              <a href="student_delete.php?id=<?= $row['student_id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="7" class="no-data">No students found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="footer">By: Christian Lascuña (Pogi) &copy; 2026</div>

</body>
</html> 