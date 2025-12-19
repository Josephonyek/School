<?php
if (!isset($user) || $user['role'] != 'admin') { header('Location: index.php'); exit(); }
?>
<h2>Admin Dashboard</h2>

<h3>Manage Students</h3>
<table border="1" cellpadding="8" cellspacing="0" style="width:100%; text-align:left;">
    <tr style="background:#eee;">
        <th>ID</th><th>Username</th><th>Status</th><th>Actions</th>
    </tr>
<?php
$stmt = $pdo->query("SELECT * FROM users WHERE role = 'student' ORDER BY id");
while ($stu = $stmt->fetch()) {
    echo "<tr>
        <td>{$stu['id']}</td>
        <td>" . htmlspecialchars($stu['username']) . "</td>
        <td>{$stu['status']}</td>
        <td>
            <a href='?suspend={$stu['id']}'>Suspend</a> |
            <a href='?activate={$stu['id']}'>Activate</a> |
            <a href='?delete={$stu['id']}'>Delete</a>
        </td>
    </tr>";
}

// Actions
if (isset($_GET['suspend'])) {
    $pdo->prepare("UPDATE users SET status='suspended' WHERE id=? AND role='student'")->execute([$_GET['suspend']]);
    header('Location: dashboard.php');
}
if (isset($_GET['activate'])) {
    $pdo->prepare("UPDATE users SET status='active' WHERE id=? AND role='student'")->execute([$_GET['activate']]);
    header('Location: dashboard.php');
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM users WHERE id=? AND role='student'")->execute([$_GET['delete']]);
    header('Location: dashboard.php');
}
?>
</table>

<h3>Create New Exam</h3>
<form method="post">
    <input type="text" name="exam_title" placeholder="Exam Title" required style="width:100%; padding:10px;"><br><br>
    <textarea name="exam_desc" placeholder="Exam Description/Instructions" rows="4" style="width:100%; padding:10px;"></textarea><br><br>
    <button type="submit" name="add_exam">Create Exam</button>
</form>
<?php
if (isset($_POST['add_exam'])) {
    $pdo->prepare("INSERT INTO exams (title, description) VALUES (?, ?)")
        ->execute([$_POST['exam_title'], $_POST['exam_desc']]);
    echo "<p style='color:green;'>Exam created!</p>";
}
?>

<h3>Upload Course Material</h3>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="course_title" placeholder="Course Title" required style="width:100%; padding:10px;"><br><br>
    <textarea name="course_desc" placeholder="Description" rows="4" style="width:100%; padding:10px;"></textarea><br><br>
    <input type="file" name="course_file"><br><br>
    <button type="submit" name="add_course">Upload Course</button>
</form>
<?php
if (isset($_POST['add_course'])) {
    if (!empty($_FILES['course_file']['name'])) {
        $target = "uploads/" . time() . "_" . basename($_FILES['course_file']['name']);
        if (move_uploaded_file($_FILES['course_file']['tmp_name'], $target)) {
            $pdo->prepare("INSERT INTO courses (title, description, file_path) VALUES (?, ?, ?)")
                ->execute([$_POST['course_title'], $_POST['course_desc'], $target]);
            echo "<p style='color:green;'>Course uploaded!</p>";
        }
    }
}

// Create folders if not exist
if (!is_dir('uploads')) mkdir('uploads', 0777, true);
if (!is_dir('submissions')) mkdir('submissions', 0777, true);
?>

<h3>Exam Submissions</h3>
<table border="1" cellpadding="8" cellspacing="0" style="width:100%;">
    <tr style="background:#eee;"><th>Student</th><th>Exam</th><th>Submitted At</th><th>File</th></tr>
<?php
$stmt = $pdo->query("SELECT s.*, u.username, e.title AS exam_title 
                     FROM exam_submissions s
                     JOIN users u ON s.student_id = u.id
                     JOIN exams e ON s.exam_id = e.id
                     ORDER BY s.submitted_at DESC");
while ($sub = $stmt->fetch()) {
    echo "<tr>
        <td>" . htmlspecialchars($sub['username']) . "</td>
        <td>" . htmlspecialchars($sub['exam_title']) . "</td>
        <td>{$sub['submitted_at']}</td>
        <td><a href='{$sub['file_path']}' target='_blank'>Download Answer</a></td>
    </tr>";
}
if ($stmt->rowCount() == 0) echo "<tr><td colspan='4'>No submissions yet.</td></tr>";
?>
</table>