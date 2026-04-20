<?php
include "config/database.php";

$pdo = get_database_connection();

/* ================= INSERT ================= */
if (isset($_POST['add'])) {

    $stmt = $pdo->prepare("
        INSERT INTO students
        (student_name, student_email, student_course)
        VALUES (:name,:email,:course)
    ");

    $stmt->execute([
        ':name' => $_POST['student_name'],
        ':email' => $_POST['student_email'],
        ':course' => $_POST['student_course']
    ]);

    header("Location:index.php");
    exit;
}

/* ================= DELETE ================= */
if (isset($_GET['delete'])) {

    $stmt = $pdo->prepare(
        "DELETE FROM students WHERE student_id=:id"
    );

    $stmt->execute([
        ':id' => $_GET['delete']
    ]);

    header("Location:index.php");
    exit;
}

/* ================= UPDATE ================= */

$editStudent = null;

if (isset($_GET['edit'])) {

    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = :id");
    $stmt->execute([
        ':id' => $_GET['edit']
    ]);

    $editStudent = $stmt->fetch(PDO::FETCH_ASSOC);
}


if (isset($_POST['update'])) {

    $stmt = $pdo->prepare("
        UPDATE students SET
        student_name=:name,
        student_email=:email,
        student_course=:course
        WHERE student_id=:id
    ");

    $stmt->execute([
        ':name' => $_POST['student_name'],
        ':email' => $_POST['student_email'],
        ':course' => $_POST['student_course'],
        ':id' => $_POST['student_id']
    ]);

    header("Location:index.php");
    exit;
}

/* ================= SELECT ================= */
$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>




<h2>Add Student</h2>

<form method="POST">
    Name:
    <input type="text" name="student_name" required>

    Email:
    <input type="email" name="student_email" required>

    Course:
    <input type="text" name="student_course" required>

    <button name="add">Add Student</button>
</form>

<hr>



<h2>Student List</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Action</th>
</tr>
<?php foreach ($students as $row): ?>
<tr>

<td><?= $row['student_id']; ?></td>

<td>
<form method="POST" action="index.php">

<input type="hidden"
name="student_id"
value="<?= $row['student_id']; ?>">

<input type="text"
name="student_name"
value="<?= $row['student_name']; ?>"
required>
</td>

<td>
<input type="email"
name="student_email"
value="<?= $row['student_email']; ?>"
required>
</td>

<td>
<input type="text"
name="student_course"
value="<?= $row['student_course']; ?>"
required>
</td>

<td>
<a href="index.php?edit=<?= $row['student_id']; ?>">
Edit
</a>

<a href="?delete=<?= $row['student_id']; ?>"
onclick="return confirm('Delete Student?')">
Delete
</a>

</form>
</td>

</tr>
<?php endforeach; ?>

</table>

<?php if ($editStudent): ?>

<h2>Edit Student</h2>

<form method="POST">

<input type="hidden"
name="student_id"
value="<?= $editStudent['student_id']; ?>">

Name:
<input type="text"
name="student_name"
value="<?= $editStudent['student_name']; ?>"
required>

Email:
<input type="email"
name="student_email"
value="<?= $editStudent['student_email']; ?>"
required>

Course:
<input type="text"
name="student_course"
value="<?= $editStudent['student_course']; ?>"
required>

<button type="submit" name="update">
Update Student
</button>

<a href="index.php">Cancel</a>

</form>

<hr>

<?php endif; ?>