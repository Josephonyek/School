<?php
if (!isset($user)) { header('Location: index.php'); exit(); }
?>
<h2>Welcome, <?php echo htmlspecialchars($user['username']); ?> (Student)</h2>

<h3>Available Exams</h3>
<?php
$stmt = $pdo->query("SELECT * FROM exams ORDER BY created_at DESC");
while ($exam = $stmt->fetch()) {
    echo "<div style='border:1px solid #ccc; padding:15px; margin:15px 0; border-radius:8px;'>";
    echo "<h4>" . htmlspecialchars($exam['title']) . "</h4>";
    echo "<p>" . nl2br(htmlspecialchars($exam['description'])) . "</p>";

    // Check if already submitted
    $check = $pdo->prepare("SELECT id FROM exam_submissions WHERE exam_id = ? AND student_id = ?");
    $check->execute([$exam['id'], $user['id']]);

    if ($check->rowCount() > 0) {
        echo "<p style='color:green; font-weight:bold;'>✓ You have already submitted this exam.</p>";
    } else {
        echo "<form method='post' enctype='multipart/form-data'>
                <input type='hidden' name='exam_id' value='{$exam['id']}'>
                <label>Upload your answer (PDF, Image, Word):</label><br>
                <input type='file' name='answer_file' required accept='.pdf,.doc,.docx,.jpg,.jpeg,.png'><br><br>
                <button type='submit' name='submit_exam'>Submit Answer</button>
              </form>";
    }
    echo "</div>";
}

// Handle submission
if (isset($_POST['submit_exam'])) {
    $exam_id = $_POST['exam_id'];
    $student_id = $user['id'];

    $check->execute([$exam_id, $student_id]);
    if ($check->rowCount() == 0 && !empty($_FILES['answer_file']['name'])) {
        $filename = time() . "_" . $student_id . "_" . basename($_FILES['answer_file']['name']);
        $target = "submissions/" . $filename;

        if (move_uploaded_file($_FILES['answer_file']['tmp_name'], $target)) {
            $pdo->prepare("INSERT INTO exam_submissions (exam_id, student_id, file_path) VALUES (?, ?, ?)")
                ->execute([$exam_id, $student_id, $target]);
            echo "<p style='color:green; font-weight:bold;'>Answer submitted successfully!</p>";
        } else {
            echo "<p style='color:red;'>Upload failed.</p>";
        }
    }
}
?>

<h3>Courses & Materials</h3>
<?php
$stmt = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC");
while ($course = $stmt->fetch()) {
    echo "<div style='border:1px solid #ccc; padding:15px; margin:15px 0; border-radius:8px;'>";
    echo "<h4>" . htmlspecialchars($course['title']) . "</h4>";
    echo "<p>" . nl2br(htmlspecialchars($course['description'])) . "</p>";
    if ($course['file_path']) {
        echo "<a href='{$course['file_path']}' target='_blank'>Download File</a>";
    }
    echo "</div>";
}
?>